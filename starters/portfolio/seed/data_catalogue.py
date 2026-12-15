"""Sample content for Starter Catalogue: a painter and printmaker called Wren Halloway. All names are invented."""
import json, os

OPTIONS = {
    'blogname': 'Wren Halloway',
    'blogdescription': 'Paintings and prints, Leeds',
    'woocommerce_currency': 'GBP',
    'woocommerce_coming_soon': 'no',
    'woocommerce_store_pages_only': 'no',
    'woocommerce_default_country': 'GB',
    'woocommerce_store_city': 'Leeds',
    'woocommerce_notify_low_stock_amount': '10',
    'woocommerce_cart_redirect_after_add': 'no',
    'woocommerce_enable_ajax_add_to_cart': 'yes',
}

WORKS = [
    dict(slug='harbour', no='021', title='Harbour, late', medium='Acrylic and screenprint on canvas', size='120 × 95 cm', year=2026, status='Available', price='£2,400', img='photo-1531913764164-f85c52e6e654',
         text='Started from a misprinted harbour poster. The red is the same ink as the print edition below.'),
    dict(slug='yellow-room', no='020', title='Yellow room', medium='Acrylic on canvas', size='140 × 90 cm', year=2026, status='Sold', img='photo-1532640331846-d2da5987c3ee',
         text='Painted over a winter when the studio heating broke. Collected privately, Leeds.'),
    dict(slug='blue-hours', no='019', title='Blue hours', medium='Acrylic on canvas', size='100 × 80 cm', year=2025, status='Available', price='£1,900', img='photo-1552312097-8ef75595e2a2',
         text='Five layers of blue and one of yellow, sanded back between each.'),
    dict(slug='offcut-7', no='018', title='Offcut no. 7', medium='Oil and collage on board', size='60 × 45 cm', year=2025, status='Sold', img='photo-1548685913-70235e21eab2',
         text='Made from the trimmed edges of the Offcuts print run.'),
    dict(slug='pink-weather', no='017', title='Pink weather', medium='Acrylic on canvas', size='90 × 60 cm', year=2025, status='Available', price='£1,350', img='photo-1531056416665-266c4099c928',
         text='The softest thing I have made. It took eleven months.'),
    dict(slug='night-shift', no='016', title='Night shift', medium='Acrylic on linen', size='120 × 90 cm', year=2024, status='Sold', img='photo-1551619276-f77b2c749711',
         text='Painted at night, mostly in the dark, as an experiment I won’t repeat.'),
]

PRINTS = [
    dict(title='Harbour, late (print)', ed='Edition of 40', left=12, price='85', img='photo-1531913764164-f85c52e6e654'),
    dict(title='Offcuts I', ed='Edition of 30', left=4, price='65', img='photo-1548685913-70235e21eab2'),
    dict(title='Blue hours (print)', ed='Edition of 50', left=31, price='85', img='photo-1552312097-8ef75595e2a2'),
    dict(title='Studio floor', ed='Edition of 25', left=0, price='120', img='photo-1766083274393-e766c4b3d38a'),
]


def row(label, value):
    return f'''<!-- wp:group {{"style":{{"spacing":{{"blockGap":"18px"}}}},"layout":{{"type":"grid","columnCount":null,"minimumColumnWidth":null}},"className":"detail-row"}} -->
<div class="wp-block-group detail-row"><!-- wp:paragraph {{"className":"is-style-label","textColor":"muted"}} --><p class="is-style-label has-muted-color has-text-color">{label}</p><!-- /wp:paragraph --><!-- wp:paragraph {{"className":"is-style-label"}} --><p class="is-style-label">{value}</p><!-- /wp:paragraph --></div>
<!-- /wp:group -->'''


def content(w):
    status = '<span class="dot sold"></span>Sold' if w['status'] == 'Sold' else f'<span class="dot"></span>Available · {w["price"]}'
    cta = 'Commission something similar' if w['status'] == 'Sold' else 'Enquire about this painting'
    return f'''<!-- wp:group {{"className":"work-details","style":{{"spacing":{{"blockGap":"8px"}}}},"layout":{{"type":"default"}}}} -->
<div class="wp-block-group work-details">
{row('Medium', w['medium'])}
{row('Size', w['size'])}
{row('Year', w['year'])}
{row('Status', status)}
</div>
<!-- /wp:group -->

<!-- wp:paragraph {{"fontSize":"medium","style":{{"layout":{{"selfStretch":"fit"}}}}}} -->
<p class="has-medium-font-size" style="max-width:44ch">{w['text']}</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {{"style":{{"spacing":{{"blockGap":"10px"}}}}}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/#info">{cta}</a></div>
<!-- /wp:button --><!-- wp:button {{"className":"is-style-alt"}} -->
<div class="wp-block-button is-style-alt"><a class="wp-block-button__link wp-element-button" href="/#shop">See prints</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
'''


def build(wp, media_id, media_url, workdir):
    cat = wp('term', 'list', 'category', '--slug=works', '--field=term_id') or \
        wp('term', 'create', 'category', 'Works', '--slug=works', '--porcelain')
    for t in ('Available', 'Sold'):
        if not wp('term', 'list', 'post_tag', f'--slug={t.lower()}', '--field=term_id'):
            wp('term', 'create', 'post_tag', t, f'--slug={t.lower()}')
    for i, w in enumerate(reversed(WORKS)):
        f = os.path.join(workdir, f'{w["slug"]}.html')
        open(f, 'w').write(content(w))
        excerpt = f'{w["medium"]}, {w["size"]}' + (f' · {w["price"]}' if w['status'] == 'Available' else '')
        pid = wp('post', 'create', f, f'--post_title={w["title"]}', f'--post_name={w["slug"]}',
                 '--post_status=publish', f'--post_excerpt={excerpt}', f'--post_category={cat}',
                 f'--tags_input={w["status"]}', f'--post_date={w["year"]}-0{i + 1}-12 10:00:00', '--porcelain')
        for k, v in (('_starter_sample', '1'), ('work_no', w['no']), ('_thumbnail_id', media_id(w['img']))):
            wp('post', 'meta', 'update', pid, k, v)
        print('work', w['title'], pid)

    for i, p in enumerate(PRINTS):
        args = ['wc', 'product', 'create', '--user=admin', f'--name={p["title"]}', '--type=simple',
                f'--regular_price={p["price"]}', f'--short_description={p["ed"]} · 50 × 70 cm',
                f'--description=Screenprint, signed and numbered. {p["ed"]}, 50 × 70 cm, on 300gsm cotton paper. Ships flat.',
                '--manage_stock=true', f'--stock_quantity={p["left"]}', f'--menu_order={i}',
                f'--images={json.dumps([{"id": int(media_id(p["img"]))}])}', '--porcelain']
        pid = wp(*args)
        wp('post', 'meta', 'update', pid, '_starter_sample', '1')
        print('print', p['title'], pid)
