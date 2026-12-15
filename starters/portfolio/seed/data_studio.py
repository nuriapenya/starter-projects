"""Sample content for Starter Studio: a design studio called Lindqvist. All names are invented."""
import os

OPTIONS = {
    'blogname': 'Lindqvist',
    'blogdescription': 'Independent design studio, Copenhagen',
    'posts_per_page': '12',
}

PROJECTS = [
    dict(slug='kilde', title='Kilde Ferments', what='Identity, packaging', year=2026, img='photo-1614036634955-ae5e90f9b9eb',
         client='Kilde Ferments', role='Identity, packaging, art direction', team='Noa Lindqvist, Arvid Sand',
         brief='A Copenhagen kombucha brewery moving from farmers’ markets into 400 supermarkets.',
         body='Kilde needed to be found on a crowded chilled shelf without shouting. We built the identity around one yellow, a heavy grotesque wordmark and a flavour code that reads from two metres away. The tins print in two colours to keep costs down.',
         seq=['photo-1715154470884-1c2be0b0129f', 'photo-1750537735437-847075c29538', 'photo-1716471330463-f475b00f0506']),
    dict(slug='one-savings', title='One Savings', what='Identity', year=2025, img='photo-1763705857736-2b4f16a33758',
         client='One Savings', role='Identity, cards, app icon', team='Noa Lindqvist, Mia Brandt',
         brief='A savings account with one rule: you can only open one.',
         body='The name was the strategy, so the identity stays out of its way. An orange that is easy to spot in a wallet, a lowercase wordmark and a card system with no numbers on the front.',
         seq=['photo-1572044162444-ad60f128bdea', 'photo-1574944986778-1791b484fef5', 'photo-1716471330463-f475b00f0506']),
    dict(slug='formlab', title='Formlab KBH', what='Wayfinding, identity', year=2025, img='photo-1574944986778-1791b484fef5',
         client='Formlab KBH', role='Identity, wayfinding, print', team='Noa Lindqvist',
         brief='A design school for children aged 6 to 14, in a converted printworks.',
         body='Six shapes, six colours, one for each studio. Children learn the building by shape before they can read the signs, and the same set runs through certificates, tote bags and the website.',
         seq=['photo-1763705857736-2b4f16a33758', 'photo-1715154470884-1c2be0b0129f', 'photo-1572044162444-ad60f128bdea']),
    dict(slug='halv', title='Halv Skincare', what='Packaging', year=2024, img='photo-1695712551784-05cb81e073b4',
         client='Halv', role='Packaging, range architecture', team='Noa Lindqvist, Arvid Sand',
         brief='Four products, half the packaging of the category average.',
         body='Every box we removed had to be replaced with clarity on the bottle itself. Embossed product names, one ink colour and a refill pouch that ships flat.',
         seq=['photo-1790861286814-0fcb8ed0a4c9', 'photo-1763668177859-0ed5669a795e', 'photo-1716471330463-f475b00f0506']),
    dict(slug='stol', title='Stol Furniture', what='Identity, catalogue', year=2024, img='photo-1640938776314-4d303f8a1380',
         client='Stol', role='Identity, catalogue, photography direction', team='Noa Lindqvist, Mia Brandt',
         brief='A family chair maker in its third generation, launching its first direct-to-customer range.',
         body='We kept the grandfather’s stencil lettering and gave it a proper type family. The catalogue photographs every chair against the same wall, in the same light, so the range reads as one.',
         seq=['photo-1699588772787-1eed3b726e0a', 'photo-1605459468681-0a82694890da', 'photo-1716471330463-f475b00f0506']),
    dict(slug='ume', title='Ume Ceramics', what='Identity, web', year=2023, img='photo-1605459468681-0a82694890da',
         client='Ume Ceramics', role='Identity, website, shop', team='Noa Lindqvist',
         brief='A two-person ceramics studio that sells out every kiln and wanted a waiting list instead of a shop.',
         body='A quiet identity in italic serif, and a website with a single job: join the list for the next firing. The list grew to 3,200 people in the first year.',
         seq=['photo-1762922425155-d03e6997e33e', 'photo-1771523351104-03d9c2cc347c', 'photo-1716471330463-f475b00f0506']),
]


def label_col(label, value):
    return f'''<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {{"className":"is-style-label","textColor":"muted"}} -->
<p class="is-style-label has-muted-color has-text-color">{label}</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {{"style":{{"spacing":{{"margin":{{"top":"4px"}}}}}}}} -->
<p style="margin-top:4px">{value}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->'''


def image(mid, url, alt, ratio='16/9', align=''):
    a = f',"align":"{align}"' if align else ''
    cls = f' align{align}' if align else ''
    return f'''<!-- wp:image {{"id":{mid},"sizeSlug":"full","linkDestination":"none","aspectRatio":"{ratio}","scale":"cover"{a}}} -->
<figure class="wp-block-image{cls} size-full"><img src="{url}" alt="{alt}" class="wp-image-{mid}" style="aspect-ratio:{ratio.replace('/', ' / ')};object-fit:cover"/></figure>
<!-- /wp:image -->'''


def content(p, media_id, media_url):
    lead = image(media_id(p['img']), media_url(p['img']), p['title'])
    gallery_imgs = '\n'.join(
        f'''<!-- wp:image {{"id":{media_id(s)},"sizeSlug":"large","linkDestination":"none"}} -->
<figure class="wp-block-image size-large"><img src="{media_url(s)}" alt="{p['title']}, detail" class="wp-image-{media_id(s)}"/></figure>
<!-- /wp:image -->''' for s in p['seq'])
    return f'''<!-- wp:columns {{"className":"is-style-ruled","style":{{"spacing":{{"margin":{{"top":"clamp(28px, 4vw, 48px)","bottom":"clamp(24px, 4vw, 40px)"}}}}}}}} -->
<div class="wp-block-columns is-style-ruled" style="margin-top:clamp(28px, 4vw, 48px);margin-bottom:clamp(24px, 4vw, 40px)">
{label_col('Client', p['client'])}
{label_col('Year', p['year'])}
{label_col('Role', p['role'])}
{label_col('Team', p['team'])}
</div>
<!-- /wp:columns -->

{lead}

<!-- wp:columns {{"style":{{"spacing":{{"margin":{{"top":"clamp(48px, 7vw, 96px)","bottom":"clamp(48px, 7vw, 96px)"}}}}}}}} -->
<div class="wp-block-columns" style="margin-top:clamp(48px, 7vw, 96px);margin-bottom:clamp(48px, 7vw, 96px)">
<!-- wp:column {{"width":"33%"}} -->
<div class="wp-block-column" style="flex-basis:33%"><!-- wp:paragraph {{"className":"is-style-label","textColor":"muted"}} -->
<p class="is-style-label has-muted-color has-text-color">The brief</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {{"fontSize":"large","style":{{"typography":{{"letterSpacing":"-0.015em","lineHeight":"1.25"}}}}}} -->
<p class="has-large-font-size" style="letter-spacing:-0.015em;line-height:1.25">{p['brief']}</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {{"textColor":"muted","style":{{"typography":{{"fontSize":"18px","lineHeight":"1.55"}}}}}} -->
<p class="has-muted-color has-text-color" style="font-size:18px;line-height:1.55">{p['body']}</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:gallery {{"columns":2,"imageCrop":true,"linkTo":"none","sizeSlug":"large","style":{{"spacing":{{"blockGap":{{"top":"clamp(14px, 1.6vw, 24px)","left":"clamp(14px, 1.6vw, 24px)"}}}}}}}} -->
<figure class="wp-block-gallery has-nested-images columns-2 is-cropped">
{gallery_imgs}
</figure>
<!-- /wp:gallery -->
'''


def build(wp, media_id, media_url, workdir):
    cat = wp('term', 'list', 'category', '--slug=work', '--field=term_id') or \
        wp('term', 'create', 'category', 'Work', '--slug=work', '--porcelain')
    # Newest first in the grid, so create oldest first with real dates.
    for i, p in enumerate(reversed(PROJECTS)):
        f = os.path.join(workdir, f'{p["slug"]}.html')
        open(f, 'w').write(content(p, media_id, media_url))
        pid = wp('post', 'create', f, f'--post_title={p["title"]}', f'--post_name={p["slug"]}',
                 '--post_status=publish', f'--post_excerpt={p["what"]}', f'--post_category={cat}',
                 f'--post_date={p["year"]}-0{(i % 6) + 2}-15 10:00:00', '--porcelain')
        wp('post', 'meta', 'update', pid, '_starter_sample', '1')
        wp('post', 'meta', 'update', pid, '_thumbnail_id', media_id(p['img']))
        print('created', p['title'], pid)
    # The default Uncategorized category stays, but nothing sits in it.
