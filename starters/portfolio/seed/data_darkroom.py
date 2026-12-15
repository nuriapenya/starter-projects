"""Sample content for Starter Darkroom: a photographer called Elio Marsh. All names are invented."""
import os

OPTIONS = {
    'blogname': 'Elio Marsh',
    'blogdescription': 'Portraits, weddings and weather. Lisbon.',
}

SERIES = [
    dict(slug='quiet-faces', title='Quiet Faces', kind='Portraits', when='2021 to now', count=48, img='photo-1506863530036-1efeddceb993',
         intro='Strangers and friends, photographed in the same north-facing room, always in the last hour of daylight.',
         frames=['photo-1533933269825-da140ad3132f', 'photo-1587397845856-e6cf49176c70', 'photo-1517462964-21fdcec3f25b']),
    dict(slug='ana-tomas', title='Ana & Tomás', kind='Wedding', when='Sintra, 2026', count=412, img='photo-1519741196428-6a2175fa2557',
         intro='A small wedding in a borrowed garden. Forty guests, one long table and a thunderstorm at seven.',
         frames=['photo-1539357521934-197bc014f047', 'photo-1524650448000-02d0a2aeb6cb', 'photo-1622841345591-07927ccaf6af']),
    dict(slug='low-cloud', title='Low Cloud', kind='Landscape', when='2019 to now', count=36, img='photo-1484402628941-0bb40fc029e7',
         intro='Mountains I have walked into before sunrise, waiting for the weather to do something.',
         frames=['photo-1486707471592-8e7eb7e36f78', 'photo-1491824989090-cc2d0b57eb0d', 'photo-1622841345591-07927ccaf6af']),
    dict(slug='night-studio', title='Night Studio', kind='Personal', when='2024', count=20, img='photo-1555655139-6098ba690004',
         intro='One lamp, one black wall, and friends who agreed to stay late.',
         frames=['photo-1517462964-21fdcec3f25b', 'photo-1533933269825-da140ad3132f', 'photo-1587397845856-e6cf49176c70']),
    dict(slug='film-days', title='Film Days', kind='Travel', when='2023 to now', count=64, img='photo-1598690594129-f79eee68761f',
         intro='Contact sheets from the roll I always carry, mostly between jobs.',
         frames=['photo-1491824989090-cc2d0b57eb0d', 'photo-1486707471592-8e7eb7e36f78', 'photo-1484402628941-0bb40fc029e7']),
]


def img(mid, url, alt, ratio):
    return f'''<!-- wp:image {{"id":{mid},"sizeSlug":"full","linkDestination":"none","aspectRatio":"{ratio}","scale":"cover"}} -->
<figure class="wp-block-image size-full"><img src="{url}" alt="{alt}" class="wp-image-{mid}" style="aspect-ratio:{ratio.replace('/', ' / ')};object-fit:cover"/></figure>
<!-- /wp:image -->'''


def meta(label, value):
    return f'''<!-- wp:group {{"className":"meta-list","style":{{"spacing":{{"blockGap":"2px"}}}},"layout":{{"type":"flex","orientation":"vertical"}}}} -->
<div class="wp-block-group meta-list"><!-- wp:paragraph {{"className":"is-style-label","textColor":"muted"}} --><p class="is-style-label has-muted-color has-text-color">{label}</p><!-- /wp:paragraph --><!-- wp:paragraph {{"className":"is-style-label"}} --><p class="is-style-label">{value}</p><!-- /wp:paragraph --></div>
<!-- /wp:group -->'''


def content(s, media_id, media_url):
    f = s['frames']
    return f'''<!-- wp:group {{"style":{{"spacing":{{"margin":{{"top":"24px"}},"blockGap":"clamp(20px, 4vw, 56px)"}}}},"layout":{{"type":"flex","flexWrap":"wrap"}}}} -->
<div class="wp-block-group" style="margin-top:24px">
{meta('Type', s['kind'])}
{meta('When', s['when'])}
{meta('Frames', s['count'])}
</div>
<!-- /wp:group -->

<!-- wp:paragraph {{"textColor":"soft","style":{{"spacing":{{"margin":{{"top":"clamp(28px, 4vw, 48px)","bottom":"clamp(28px, 4vw, 48px)"}}}},"typography":{{"fontFamily":"var(--wp--preset--font-family--serif)","fontStyle":"italic","fontWeight":"300","fontSize":"clamp(22px, 2.2vw, 30px)","lineHeight":"1.3"}}}}}} -->
<p class="has-soft-color has-text-color" style="margin-top:clamp(28px, 4vw, 48px);margin-bottom:clamp(28px, 4vw, 48px);font-family:var(--wp--preset--font-family--serif);font-size:clamp(22px, 2.2vw, 30px);font-style:italic;font-weight:300;line-height:1.3;max-width:60ch">{s['intro']}</p>
<!-- /wp:paragraph -->

{img(media_id(s['img']), media_url(s['img']), s['title'], '3/2')}

<!-- wp:columns {{"style":{{"spacing":{{"blockGap":{{"left":"10px","top":"10px"}},"margin":{{"top":"10px","bottom":"10px"}}}}}}}} -->
<div class="wp-block-columns" style="margin-top:10px;margin-bottom:10px">
<!-- wp:column -->
<div class="wp-block-column">{img(media_id(f[0]), media_url(f[0]), s['title'] + ', frame', '4/5')}</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">{img(media_id(f[1]), media_url(f[1]), s['title'] + ', frame', '4/5')}</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

{img(media_id(f[2]), media_url(f[2]), s['title'] + ', frame', '3/2')}
'''


def build(wp, media_id, media_url, workdir):
    cat = wp('term', 'list', 'category', '--slug=series', '--field=term_id') or \
        wp('term', 'create', 'category', 'Series', '--slug=series', '--porcelain')
    for i, s in enumerate(reversed(SERIES)):
        f = os.path.join(workdir, f'{s["slug"]}.html')
        open(f, 'w').write(content(s, media_id, media_url))
        pid = wp('post', 'create', f, f'--post_title={s["title"]}', f'--post_name={s["slug"]}',
                 '--post_status=publish', f'--post_excerpt={s["kind"]}', f'--post_category={cat}',
                 f'--post_date=2026-0{i + 1}-10 10:00:00', '--porcelain')
        wp('post', 'meta', 'update', pid, '_starter_sample', '1')
        wp('post', 'meta', 'update', pid, '_thumbnail_id', media_id(s['img']))
        print('created', s['title'], pid)
