# Starter projects: gallery to published site

Lightning Week prototype by Núria Peña. Static HTML, no build step. Agents: read this first.

## Work on it

Live: https://lightning-week-templates.space.fast/ (Automattic sign-in). Every push to `main` publishes there through Spacefast; every other branch and pull request gets its own preview link, posted on the PR.

1. Ask Núria to add you as a collaborator, then clone.
2. `python3 -m http.server 4320` in the repo, open http://localhost:4320/
3. Branch off `main`, one idea per branch (`yourname/what-it-tries`).
4. Push and open a pull request. Share the preview link from the PR, not screenshots of localhost.
5. Merge to `main` only what the team agreed on; `main` is the version everyone sees.

Ground rules:

- **This repo is public.** No internal links (Slack, P2s, Linear, internal tools), no internal numbers or metrics, no master site addresses, no customer data. Describe an internal source in plain words instead.
- **Design bar:** Squarespace-level restraint. Photo-led, one strong idea per page, 1 or 2 typefaces, lots of space, a clear main action. No decorative gimmicks, fake widgets or CSS illustrations. Frame, Contact sheet, Stage and Mural in `starters/portfolio/` are the bar.
- **Gallery layout follows Lovable's templates page.** Don't drift from it without a reason.
- **Keep it static.** No build step, no dependencies; `index.html` holds data, views and the router.
- Update this README when you change a step, so the next person (or agent) starts from the truth.

Flow: **gallery → starter page (a few fields) → Studio (web) builds it in the browser → checkout (with sign-up) → back in Studio, live.** Secondary: send the template to your own agent (Claude, ChatGPT, Gemini, Copilot).

The product name is **Starter projects** (Núria, 2026-12-14, replacing "Starters", which replaced "templates"; "templates" clashed with block templates and themes). It shows in labels only: nav (Resources > Features > Starter projects), breadcrumb, search, page titles. Gallery header: H1 "Starter projects", left-aligned, with "Real sites, made by people. Make one yours in minutes, in Studio or with your agent." and the search on the right. Body copy stays neutral ("Start with this site"). The folder and code identifiers still say recipe.

Layout of the gallery and template page follows Lovable's public templates page (lovable.dev/templates): filter sidebar plus a card grid, then a detail page with a live preview on the left and the title and main button on the right. Styling is WordPress.com: `tokens.css` (copied from `kit/tokens.css`), Recoleta for marketing headings only, brand blue for the one primary action.

## Files

- `index.html`: everything (data, views, hash router). Routes: `#/`, `#/s/<query>` (search results), `#/t/<id>` (old `#/r/<id>` links redirect), `#/editor`, `#/checkout` (old `#/signup` links redirect there).
- `tokens.css`: WordPress.com tokens. Re-copy from `kit/` if the kit changes.

Local: `python3 -m http.server 4320` here, then http://localhost:4320/

## What each step shows

Header: copy of the live wordpress.com nav (checked on wordpress.com/themes, 2026-12-14): Products and Resources mega menus with the real columns (Starter projects added under Resources > Features), Support, Pricing, Log in, Get started. A template search sits on the right.

1. **Gallery.** 69 starters, 24 per page (filters reset to page 1): the 30 real portfolio pages from `starters/portfolio/` (shown live in scaled iframes, labelled with their direction name and sub-type) interleaved with 30 drawn ones. Squarespace-style grid: 3 wide columns, 4:3 thumbnails, 32px gaps, name and sub-type only on hover, the page scrolls inside the card on hover, cards rise in on scroll (all motion off with reduced motion). Portfolio starter pages hide the colour and font pickers; site name and headline are swapped inside the real page as you type. In Websites, Stores and Add-ons, shown as Framer-style thumbnails (rounded preview, title, subcategory). About half are "framed": the hero photo blurred behind an inset preview, some with a phone preview on top (set in `FRAMED`). Category and subcategory filters work. Typing in either search opens the results page.
1b. **Search results** (`#/s/<query>`). Framer-marketplace layout: Category and Plan filters, sorted by relevance, a 4-column grid of thumbnails matching the query. Updates as you type.
2. **Starter page.** Live preview on the left (desktop and mobile; the solar calculator works). On the right: a 2 to 3 line description, site name, headline, sometimes one template-specific field (the solar rate, for example), colour dots. Primary: "Start with this site", which opens Studio. Secondary: one "Use with your agent" pill (stacked agent logos) that opens a menu of Claude, ChatGPT, Gemini, Copilot and "Copy prompt for any agent". Each agent opens that app in a new tab with the prompt already in the chat box: Claude (`claude.ai/new?q=`), ChatGPT (`chatgpt.com/?q=`), Copilot (`copilot.microsoft.com/?q=`). Gemini has no public prefill link, so it opens a new chat and copies the prompt to paste. The prompt is also copied for every agent, as a fallback. Below: "More like this", 4 recommendations (same subcategory, then category, then shared features).
   Nine feature starters (Add-ons > Blocks), one in every six cards: analytics dashboard, mortgage calculator, pricing table, event countdown, store locator, product quiz, before and after, reviews wall, fundraiser. Each is drawn UI (`feature()` in index.html), not a whole site; its one field (rate, goal, questions…) changes the preview. The starter page is wider, with a taller preview.
   Below the grid, a dark curation band (inspired by Spacefast's recipes page): "Made by people. Checked by people." with a tilted checklist card of how a starter gets listed. The checks are made-up copy, not a real review process yet.
3. **Studio (web).** The first build step copies the starter site into a new preview site, matching the team's bet that every starter is just a site on WordPress.com. Modelled on Studio 2.0's chat-first workspace: dark sites rail (the site sits under "In your browser" until published, then under "WordPress.com"), Studio assistant chat with a Fast/Balanced/Strong model picker, preview with Desktop/Mobile and Annotate (click a section, including the photo strip, and the chat gets "On the hero: …"). "Upgrade" opens a plans modal with 2 or 3 plans picked for the template (simple sites: Personal and Premium; most sites: Personal, Premium, Business; stores: Business and Commerce), with Monthly/Yearly billing and the recommended plan marked. Choosing a plan goes to checkout. After publishing, the modal is "Change your plan": the paid plan shows as "Your plan", higher ones say Upgrade, lower ones Switch. "Publish" goes to checkout. Chips: contact form, reviews, FAQ, darker colours, undo.
4. **Checkout.** A simplified copy of the one-page checkout from `prototypes/single-page-signup` (the 2026 checkout redesign plus the account field). Header: wordmark with "Back to Studio" right beside it. Left: email (creates the account, no password), country and postal code, payment tiles (Card, Apple Pay, PayPal), card fields, Pay. Right: the site, a plan card with the same 2 or 3 plans as the Upgrade modal and 1 year / Monthly, the domain options, Due today. Pay is blocked until there is an email; "Fill test details" fills a test email and card.
5. **Back in Studio.** Status "Live", the site moves under WordPress.com in the rail, "Push changes" replaces Publish.

The pill at the bottom right jumps between steps. "Start over" clears the session.

## Real vs made up

- **Made up:** every brand, price, domain result and agent reply. Prices are illustrative. Site previews are HTML and CSS with placeholder photos from Unsplash, loaded from their CDN (needs internet). The photos are stand-ins, not the templates' real content. Thumbnails only render the nav, hero and photo strip, to keep the gallery light.
- **Agent logos** are the real marks, from Simple Icons (CC0). Fine for a prototype; check brand rules before anything ships.
- **Studio's look is approximate.** Built from public descriptions of Studio 2.0 (chat next to a live preview, Annotate, sites sidebar, Fast/Balanced/Strong tiers, account only to publish), not from the real UI. Check it against Studio before showing it.
- **Not decided:** whether a browser-only Studio site can go straight to a paid WordPress.com site at checkout (today Studio publishes via a temporary preview or sync).

## Open questions

- Where does the agent run: our editor, or Claude/ChatGPT with WordPress.com connected?
- Logged-out building: can an agent build a preview site before there is an account?
- Plan picks per starter are a guess: which plan does each one really need?
