#!/usr/bin/env python3
"""Basic static gate for the Opera+ Joomla template release; no runtime guarantees."""
from pathlib import Path
from datetime import date
import json, re, sys, xml.etree.ElementTree as ET
root = Path(__file__).resolve().parents[1]
manifest = ET.parse(root / 'templateDetails.xml').getroot()
version = manifest.findtext('version')
release_date = (root / 'RELEASE_DATE').read_text().strip()
assert date.fromisoformat(release_date).isoformat() == release_date
assert manifest.findtext('creationDate') == release_date
assert manifest.find("./files/folder[.='language']") is not None, 'Local catalog fallback must be installed'
for name in ('template_preview.png', 'template_thumbnail.png'):
    image = root / 'media/images' / name
    assert image.read_bytes().startswith(b'\x89PNG\r\n\x1a\n'), name
assert manifest.find(".//field[@name='presentationMode']").get('type') == 'opstylemode'
assert manifest.find(".//fieldset[@name='magazine']") is None
assert manifest.find(".//fieldset[@name='magazineContent']") is None
for node in manifest.findall('.//field'):
    if node.get('name', '').startswith('magazine'):
        assert node.get('showon') == 'presentationMode:magazine', node.get('name')
assets = json.loads((root / 'joomla.asset.json').read_text())
assert assets['version'] == version, 'Manifest and Web Asset version differ'
for f in manifest.findall('./files/filename'):
    assert (root / f.text).is_file(), f'Missing manifest file: {f.text}'
for f in manifest.findall('./files/folder'):
    assert (root / f.text).is_dir(), f'Missing manifest folder: {f.text}'
for lang in ('it-IT', 'en-GB'):
    p = root / 'language' / lang / 'tpl_operaplus.ini'
    entries = [line.split('=', 1)[0] for line in p.read_text().splitlines()
               if line.strip() and not line.lstrip().startswith((';','#')) and '=' in line]
    assert len(entries) == len(set(entries)), f'Duplicate translation keys: {p}'
    assert 'TPL_OPERAPLUS_XML_DESCRIPTION' in entries, f'Missing style description: {p}'
assert (root / 'CHANGELOG.md').is_file()
print(f'Opera+ {version}: manifest, assets, language keys and changelog OK')
# Joomla may request the .min.css form even for custom editor CSS.
editor = (root / 'media/css/editor.css').read_text()
assert editor == (root / 'media/css/editor.min.css').read_text(), 'Editor CSS variants differ'
for cls in ('op-editorial-lead', 'op-interview-question', 'op-interview-answer'):
    assert 'p.' + cls in editor, f'Missing importable TinyMCE format: {cls}'
    assert '.' + cls in (root / 'media/css/magazine.css').read_text(), f'Missing frontend style: {cls}'

# Uncompressed runtime asset budgets; exclude third-party Joomla assets.
# RC5/RC6: allow at most 4 KB for scoped category metadata and native navigation CSS.
for path, limit in {"media/css/template.css": 79000, "media/css/elearning.css": 32000, "media/css/elearning-fidelity.css": 11000, "media/css/homepage.css": 10000, "media/css/magazine.css": 42000, "media/css/editorial-boxes.css": 3600, "media/js/template.js": 12000}.items():
    size = (root / path).stat().st_size
    assert size <= limit, f"Runtime asset budget exceeded: {path}: {size} > {limit}"
    print(f"{path}: {size}/{limit} bytes")
assert "DatabaseInterface" not in (root / "index.php").read_text(), "SEO must not query content again"

for lang in ('it-IT', 'en-GB'):
    text = (root / 'language' / lang / 'tpl_operaplus.ini').read_text()
    for node in [n for n in manifest.findall(".//field") if n.get("name", "").startswith("magazine")]:
        for key in [node.get('label'), node.get('description')] + [o.text for o in node.findall('option')]:
            if key and key.startswith('TPL_OPERAPLUS_'):
                assert re.search(r'^' + re.escape(key) + r'=', text, re.M), f'Missing {lang}: {key}'


# All administrator copy must resolve in both site language catalogs.
admin_keys = set()
for node in manifest.findall('./config//fieldset') + manifest.findall('./config//field'):
    for attr in ('label', 'description', 'hint'):
        key = node.get(attr)
        if key:
            assert re.fullmatch(r'(?:TPL_OPERAPLUS_[A-Z0-9_]+|J[A-Z0-9_]+)', key), (node.get('name'), attr, key)
            admin_keys.add(key)
    for option in node.findall('option'):
        key = option.text or ''
        if re.fullmatch(r'\d+(?: px|:\d+)', key):
            continue
        assert re.fullmatch(r'(?:TPL_OPERAPLUS_[A-Z0-9_]+|J[A-Z0-9_]+)', key), key
        admin_keys.add(key)
for lang in ('it-IT', 'en-GB'):
    lang_text = (root / 'language' / lang / 'tpl_operaplus.ini').read_text()
    for key in admin_keys:
        if key.startswith('TPL_OPERAPLUS_'):
            assert re.search(r'^' + re.escape(key) + r'=".+"$', lang_text, re.M), (lang, key)

# Template-owned security boundaries: preserve native rendering and validate dynamic media.
assert "opSeoUrl($images->image_intro" in (root / "html/com_content/category/blog.php").read_text()
assert "getAuthorisedViewLevels()" in (root / "html/com_content/article/_magazine.php").read_text()
assert "opSeoUrl(" in (root / "html/mod_articles/_magazine.php").read_text()

# A stable-only feed must never advertise a pre-release.
assert all(n.text != "tools" for n in manifest.findall("./files/*"))
feed = ET.parse(root / "updates/stable.xml").getroot()
assert feed.tag == "updates"
assert all(u.findtext("tags/tag") == "stable" and not re.search(r"(?i)(alpha|beta|rc)", u.findtext("version") or "") for u in feed.findall("update"))
assert manifest.findtext("./updateservers/server") == "https://raw.githubusercontent.com/jeckodevelopment/tpl_operaplus/main/updates/stable.xml"

# Acceptance traceability (not manual acceptance).
import runpy
runpy.run_path(str(root / 'tools/verify_acceptance.py'))

# Dual navigation: one native module rendering, guarded by Magazine mode.
header = (root / 'index.php').read_text()
assert manifest.find("./positions/position[.='magazine-topnav']") is not None
assert "$isMagazine && $this->countModules('magazine-topnav')" in header
assert header.count("getBuffer('modules', 'magazine-topnav'") == 1
assert header.count('id="op-navigation"') == 1
assert header.count('class="op-menu-toggle"') == 1
assert header.index('class="op-mag-editorial"') < header.index('class="op-mag-topnav"')

assert 'theme-light:not(.op-magazine) .op-sidebar{background:transparent!important' in (root / 'media/css/template.css').read_text()

mag_css = (root / 'media/css/magazine.css').read_text()
assert '.op-mag-dual-nav .op-mag-topnav{grid-row:1;grid-column:2;justify-self:end;align-self:start}' in mag_css
assert '.op-mag-dual-nav .op-brand{grid-row:1;grid-column:1}' in mag_css

# Optional association fields must never gain defaults in Joomla's style form.
for key in ('footerHeading','footerTaxId','footerAddress','footerEmail','footerPec','footerText'):
    field = manifest.find(f".//field[@name='{key}']")
    assert field is not None and not field.get('default'), key

# Homepage editorial module uses the native title-aware chrome.
assert 'name="featured" style="html5"' in header
assert 'op-home-featured' in header

# Local Manrope: no provider connections even with legacy style settings.
assert not re.search(r'fonts\.(googleapis|gstatic)\.com', header)
assert "$fontMode === 'google' || ($fontMode === 'auto' && !$isMagazine)" in header
assert "$wa->useStyle('template.operaplus.manrope')" in header
assert manifest.find("./media/folder[.='fonts']") is not None
assert any(a['name'] == 'template.operaplus.manrope' and a['uri'] == 'manrope.css' for a in assets['assets'])
font = (root / 'media/fonts/manrope-variable.woff2').read_bytes()
assert font.startswith(b'wOF2') and 10000 < len(font) < 100000
assert 'SIL OPEN FONT LICENSE Version 1.1' in (root / 'media/fonts/OFL-Manrope.txt').read_text()
assert "url('../fonts/manrope-variable.woff2')" in (root / 'media/css/manrope.css').read_text()


# No copied classroom markup or behaviors: use the installed JD Learn view.
classroom = (root / 'html/com_jlms/classroom/default.php').read_text()
classroom = re.sub(r'(?m)^//[^\n]*', '', classroom)
assert re.sub(r'\s+', '', classroom) == (
    r"<?phpdeclare(strict_types=1);\defined('_JEXEC')ordie;"
    r"requireJPATH_SITE.'/components/com_jlms/tmpl/classroom/default.php';"
), 'The template classroom must only delegate to the native JD Learn layout'
print('Opera+ classroom delegates to the installed JD Learn layout')
