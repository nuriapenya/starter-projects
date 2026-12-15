"""Seed a local Studio site with a starter theme and its sample content.

Usage: python3 seed.py <starter>   (studio | darkroom | catalogue)

Copies the theme into the site, activates it, downloads the sample photos, imports them,
and creates the sample posts (or products) defined in data_<starter>.py. Safe to re-run:
it deletes the posts it created before (tagged with the meta key _starter_sample).
"""
import importlib, json, os, shutil, subprocess, sys, urllib.request

HERE = os.path.dirname(os.path.abspath(__file__))
STARTER = sys.argv[1]
SITE = os.path.expanduser(f'~/Studio/starter-{STARTER}')
THEME_SRC = os.path.join(HERE, '..', 'themes', f'starter-{STARTER}')
WORK = os.path.join(SITE, 'wp-content', 'uploads', '_seed')
data = importlib.import_module(f'data_{STARTER}')
os.makedirs(WORK, exist_ok=True)


def wp(*args, capture=True):
    r = subprocess.run(['studio', 'wp', '--path', SITE, *args], capture_output=True, text=True)
    out = (r.stdout or '').strip()
    if r.returncode != 0:
        print('wp', ' '.join(args[:3]), 'failed:', (r.stderr or out)[-400:])
    return out


def photo(pid, width=2000):
    os.makedirs(WORK, exist_ok=True)
    path = os.path.join(WORK, f'{pid}.jpg')
    if not os.path.exists(path):
        url = f'https://images.unsplash.com/{pid}?w={width}&q=80&auto=format&fit=max&fm=jpg'
        urllib.request.urlretrieve(url, path)
    return path


# 1. Theme
dest = os.path.join(SITE, 'wp-content', 'themes', f'starter-{STARTER}')
shutil.rmtree(dest, ignore_errors=True)
shutil.copytree(THEME_SRC, dest)
wp('theme', 'activate', f'starter-{STARTER}')

# 2. Site basics
for k, v in data.OPTIONS.items():
    wp('option', 'update', k, v)
wp('rewrite', 'structure', '/%postname%/')
wp('rewrite', 'flush')

# 3. Remove earlier sample content and WordPress defaults
old = wp('post', 'list', '--post_type=any', '--meta_key=_starter_sample', '--format=ids')
if old:
    wp('post', 'delete', *old.split(), '--force')
old_media = wp('post', 'list', '--post_type=attachment', '--post_status=inherit', '--meta_key=_starter_sample', '--format=ids')
if old_media:
    wp('post', 'delete', *old_media.split(), '--force')
for pid in wp('post', 'list', '--post_type=post,page', '--name=hello-world', '--format=ids').split() + \
           wp('post', 'list', '--post_type=page', '--name=sample-page', '--format=ids').split():
    wp('post', 'delete', pid, '--force')

# 4. Media
media = {}
def media_id(pid):
    if pid not in media:
        mid = wp('media', 'import', photo(pid), '--porcelain', f'--title={pid}')
        wp('post', 'meta', 'update', mid, '_starter_sample', '1')
        media[pid] = mid
    return media[pid]

def media_url(pid):
    return wp('post', 'get', media_id(pid), '--field=guid')

# 5. Content
data.build(wp=wp, media_id=media_id, media_url=media_url, workdir=WORK)
wp('cache', 'flush')
print('done', STARTER)
