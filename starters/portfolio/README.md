# Portfolio starters: 30 directions

Design directions for the first Starters category (creative portfolios), from the templates research. Static HTML, no build step. Open `index.html` to compare.

| File | Sub-type | Main action |
|---|---|---|
| `studio.html` | Designer or small studio | Start a project |
| `darkroom.html` | Photographer (portrait, wedding) | Book a shoot |
| `catalogue.html` | Artist with a print shop | Add to bag, Commission |
| `frame.html` | Film director and cinematographer | Contact representation |
| `contact-sheet.html` | Documentary and street photographer | Buy a print |
| `stage.html` | Choreographer and dancer | See upcoming dates |
| `mural.html` | Muralist and street artist | Commission a wall |
| `atelier.html` | Fashion and portrait photographer | Book a session |
| `still.html` | Still-life and product photographer | Inquire |
| `muse.html` | Portrait photographer and art director | Book me |
| `field.html` | Landscape and travel photographer | Buy a print |
| `plaster.html` | Decorative painter and limewash specialist | Request a quote |
| `noir.html` | Fashion and music photographer | Contact |
| `editor.html` | Fashion stylist | Get in touch |
| `hearth.html` | Interior designer | Book a consultation |
| `form.html` | Architecture practice | Discuss a project |
| `index-studio.html` | Independent graphic designer | Start a project |
| `north.html` | Small branding agency | Start a conversation |
| `vow.html` | Wedding photographer | Check availability |
| `plate.html` | Food photographer and stylist | Book a shoot |
| `clay.html` | Ceramicist with an online shop | Shop the collection |
| `bench.html` | Furniture maker | Commission a piece |
| `stem.html` | Floral designer for events | Inquire about your date |
| `canvas.html` | Painter and fine artist | Enquire about a work |
| `line.html` | Illustrator | Commission work |
| `motion.html` | Videographer and filmmaker | Book a film |
| `sound.html` | Musician and composer | Booking enquiries |
| `face.html` | Model and actor | Contact my agent |
| `author.html` | Novelist | Join the newsletter |
| `salon.html` | Hair and makeup artist | Book an appointment |

Round 2 (14 Dec): kept Frame, Contact sheet, Stage and Mural from the first batch and added 23 more benchmarked against Squarespace's portfolio templates. Each one has a home page, a project page (`#/work/<slug>`) and an enquiry form that validates and confirms in place. `starter.js` holds the shared routing, forms and scroll reveals.

## Made up
- Every name, client, price, quote and press mention.
- Photos are Unsplash stand-ins loaded from their CDN. A real starter ships with licensed sample photos.
- The bag and checkout in Catalogue, and shop and player UI in the newer directions, are UI only.

## Real WordPress builds

Núria picked Studio, Darkroom and Catalogue (14 Dec). Each is now a block theme on a local Studio site.

| Starter | Theme | Local site | Extras |
|---|---|---|---|
| Studio | `themes/starter-studio` | http://localhost:8885 | Jetpack Forms enquiry with budget chips |
| Darkroom | `themes/starter-darkroom` | http://localhost:8887 | Full-screen Cover, price cards, booking form |
| Catalogue | `themes/starter-catalogue` | http://localhost:8888 | WooCommerce prints with stock, mini-cart, two Jetpack forms |

- Every section is a pattern in `patterns/`, with a description written for agents.
- Projects, series and works are posts in a category (`work`, `series`, `works`). Catalogue's label number is the `work_no` post field, shown through a block binding.
- `seed/seed.py <studio|darkroom|catalogue>` copies the theme into the site, activates it and rebuilds the sample content. Safe to re-run.
- Sites need Studio running (`studio site start`). Jetpack runs in offline mode, so forms store entries locally and send no email.
- Checkout has no payment method on the local site. On WordPress.com it would use WooPayments.

### Master sites on WordPress.com

Each starter has a private master site on WordPress.com, owned by Núria. Ask her for access; addresses stay out of this repo.

No SSH on previews, so `seed.py` can't target them. Content was rebuilt through the WordPress.com MCP tools using the same `data_<x>.py` builders.

## Next
Put the three on master WordPress.com sites (needs a go-ahead), then add style variations.
