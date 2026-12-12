#!/usr/bin/env python3
"""Builds docs/site/index.html from template.html and the fragments in pages/.

    python3 docs/site/src/build.py            build (validates first)
    python3 docs/site/src/build.py --check    validate only, write nothing

Page order comes from the template's own NAV array, so navigation and content
never drift apart. Any structural error fails the build: a silently broken site
costs more than a red build.
"""
import pathlib
import re
import sys
from html.parser import HTMLParser

SRC = pathlib.Path(__file__).resolve().parent
SITE = SRC.parent
TEMPLATE = SRC / 'template.html'
PAGES = SRC / 'pages'
OUT = SITE / 'index.html'

# Real customer names never go into the docs of an open-source package.
# Add one here if it ever leaks into an example.
FORBIDDEN_WORDS = []
VOID = {'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link',
        'meta', 'source', 'track', 'wbr'}

errors, warnings = [], []


def fail(page, msg):
    errors.append('%s: %s' % (page, msg))


def warn(page, msg):
    warnings.append('%s: %s' % (page, msg))


# ------------------------------------------------------------------ template

def read_nav(template):
    """[(title, folder, [(id, title), ...]), ...] in NAV order.

    Sequential scan instead of a nested regex: NAV has brackets inside brackets,
    and any non-greedy capture of a group body stops at the `]` of its last page,
    swallowing exactly that page.
    """
    block = re.search(r'var NAV = \[(.*?)\n\];', template, re.S)
    if not block:
        sys.exit('template.html: NAV array not found')

    groups = []
    token = re.compile(r"\['([^']+)',\s*'([a-z0-9-]+)',\s*\[|\['([a-z0-9-]+)',\s*'([^']*)'\]")
    for m in token.finditer(block.group(1)):
        if m.group(1) is not None:          # group: ['Title', 'folder', [
            groups.append((m.group(1), m.group(2), []))
        elif groups:                        # page: ['id', 'Title']
            groups[-1][2].append((m.group(3), m.group(4)))

    if not groups or not any(pages for _, _, pages in groups):
        sys.exit('template.html: NAV has no pages')
    return groups


# ------------------------------------------------------------------ fragments

class Fragment(HTMLParser):
    """Checks tag balance and heading ids, and collects internal links."""

    def __init__(self, page):
        super().__init__(convert_charrefs=True)
        self.page = page
        self.stack = []
        self.ids = set()
        self.links = []

    def handle_starttag(self, tag, attrs):
        d = dict(attrs)
        if tag in ('h2', 'h3'):
            if not d.get('id'):
                fail(self.page, '<%s> without id on line %d (the side TOC needs it)'
                     % (tag, self.getpos()[0]))
            elif d['id'] in self.ids:
                fail(self.page, 'duplicate id on page: "%s"' % d['id'])
            else:
                self.ids.add(d['id'])
        elif 'id' in d:
            self.ids.add(d['id'])
        href = d.get('href', '')
        if href.startswith('#'):
            self.links.append(href[1:])
        if tag not in VOID:
            self.stack.append((tag, self.getpos()[0]))

    def handle_endtag(self, tag):
        if tag in VOID:
            return
        if not self.stack:
            fail(self.page, '</%s> without opening tag on line %d' % (tag, self.getpos()[0]))
            return
        if self.stack[-1][0] != tag:
            fail(self.page, 'expected </%s> (opened on line %d), got </%s> on line %d'
                 % (self.stack[-1][0], self.stack[-1][1], tag, self.getpos()[0]))
            for i in range(len(self.stack) - 1, -1, -1):
                if self.stack[i][0] == tag:
                    del self.stack[i:]
                    return
            return
        self.stack.pop()

    def finish(self):
        for tag, line in self.stack:
            fail(self.page, '<%s> opened on line %d and never closed' % (tag, line))


def locate(pid):
    """The fragment for an id, in any subfolder of pages/."""
    found = sorted(p for p in PAGES.rglob(pid + '.html') if not is_draft(p))
    if not found:
        return None
    if len(found) > 1:
        fail(pid, 'exists in more than one place: ' +
             ', '.join(str(f.relative_to(PAGES)) for f in found))
    return found[0]


def check_word(name, src):
    for word in FORBIDDEN_WORDS:
        if re.search(word, src, re.I):
            fail(name, 'mentions a real customer name ("%s"), use a placeholder'
                 % word.replace('\\', ''))


def check_text(pid, src):
    check_word(pid, src)
    if 'style="' in src:
        fail(pid, 'uses inline style=, styling lives in the template')
    for tag in ('section', 'script', 'style'):
        if '<%s' % tag in src:
            fail(pid, 'contains <%s>, a fragment is only the page body' % tag)
    if src.count('<article>') != 1 or src.count('</article>') != 1:
        fail(pid, 'needs exactly one <article>…</article>')
    if src.count('<h1') != 1:
        fail(pid, 'needs exactly one <h1> (found %d)' % src.count('<h1'))


def is_draft(path):
    """A file or folder starting with _ is a draft and stays out of the site."""
    return any(part.startswith(('_', '.')) for part in path.relative_to(PAGES).parts)


# --------------------------------------------------------------------- driver

def main():
    check_only = '--check' in sys.argv
    template = TEMPLATE.read_text(encoding='utf-8')
    check_word('template.html', template)

    # Without the marker the replace is a no-op and the site ships with no pages,
    # a full sidebar and every click landing on an empty page.
    marks = template.count('<!-- PAGES -->')
    if marks != 1:
        sys.exit('template.html: expected exactly one <!-- PAGES -->, found %d' % marks)

    if not any(not is_draft(p) for p in PAGES.rglob('*.html')):
        sys.exit('pages/ is empty: nothing to build')

    nav = read_nav(template)

    order = [(pid, gname, folder) for gname, folder, pages in nav for pid, _ in pages]
    known = {pid for pid, _, _ in order}

    seen = {}
    for pid, gname, _ in order:
        if pid in seen:
            fail('template.html', 'id "%s" appears in NAV under "%s" and "%s": that would emit two '
                 '<section id="%s"> and the second one would be dead' % (pid, seen[pid], gname, pid))
        seen[pid] = gname

    chunks, ids_by_page, links_by_page = [], {}, {}

    for pid, gname, folder in order:
        path = locate(pid)
        if path is None:
            fail(pid, 'is in NAV but missing from pages/ (expected at pages/%s/%s.html)'
                 % (folder, pid))
            continue

        expected = PAGES / folder
        if path.parent != expected:
            warn(pid, 'lives in pages/%s but NAV puts it in pages/%s'
                 % (path.parent.relative_to(PAGES), folder))

        body = path.read_text(encoding='utf-8').strip()
        check_text(pid, body)

        frag = Fragment(pid)
        frag.feed(body)
        frag.finish()
        ids_by_page[pid] = frag.ids
        links_by_page[pid] = frag.links

        # Every page shares one DOM, so each heading id gets the page prefix:
        # otherwise two pages with a "fields" section would make getElementById
        # return the one from the wrong page.
        body = re.sub(r'(<h[234][^>]*\sid=")([^"]+)(")',
                      lambda m: m.group(1) + pid + '__' + m.group(2) + m.group(3),
                      body)
        chunks.append('<section class="page hidden" id="%s">\n%s\n</section>' % (pid, body))

    for pid, links in links_by_page.items():
        for link in links:
            if not link:
                continue
            target, _, anchor = link.partition('/')
            if target not in known:
                fail(pid, 'link to a missing page: #%s' % link)
            elif anchor and anchor not in ids_by_page.get(target, ()):
                fail(pid, 'link to a missing anchor: #%s' % link)

    for path in sorted(PAGES.rglob('*.html')):
        if is_draft(path) or path.stem in known:
            continue
        fail(path.stem, 'pages/%s is not in NAV: register it in template.html, or '
             'rename it to _%s while it is a draft'
             % (path.relative_to(PAGES).as_posix(), path.name))

    for w in warnings:
        print('warning ', w)
    for e in errors:
        print('ERROR   ', e)

    if errors:
        print('\n%d error(s). %s was not written.' % (len(errors), OUT.name))
        sys.exit(1)

    if check_only:
        print('ok: %d valid pages (nothing written)' % len(chunks))
        return

    html = template.replace('<!-- PAGES -->', '\n\n'.join(chunks))
    html = html.replace(
        '<!DOCTYPE html>',
        '<!DOCTYPE html>\n<!-- GENERATED by docs/site/src/build.py, do not edit here: '
        'edit src/pages/ and run the build -->', 1)

    # Fixed newline: on Windows Python would write CRLF and the index.html diff
    # would show every line changed.
    with OUT.open('w', encoding='utf-8', newline='\n') as fh:
        fh.write(html)

    print('ok: %d/%d pages -> %s (%d KB, %d lines)'
          % (len(chunks), len(order), OUT.relative_to(SITE.parent),
             len(html) // 1024, html.count('\n') + 1))


main()
