# Government Polytechnic Nainital — Website

Static website for Government Polytechnic Nainital (GPN). Built with plain HTML/CSS/JS and organized into department pages, resource pages and small client-side modules (chat bot, dynamic lists, localStorage fallbacks).

## Quick start

- Open [index.html](index.html) in your browser to view the site locally.
- For a local HTTP server (recommended):
  - Python 3: `python -m http.server 8000` then open http://localhost:8000

## Project structure (high level)

- Root HTML pages:
  - [index.html](index.html)
  - [about.html](about.html)
  - [studymat.html](studymat.html)
  - [workshops.html](workshops.html)
  - [studentarea.html](studentarea.html)
  - [placement.html](placement.html)
  - [pharmacy.html](pharmacy.html)
  - [officestaff.html](officestaff.html)
  - [notice.html](notice.html)
  - Department pages: [electrical.html](electrical.html), [electronics.html](electronics.html), [mechanical.html](mechanical.html), [civil.html](civil.html), [It.html](It.html), etc.

- Assets:
  - [assets/css/](assets/css/) — styles (examples: [nav.css](assets/css/nav.css), [bot.css](assets/css/bot.css), [departments.css](assets/css/departments.css), [studymat.css](assets/css/studymat.css))
  - [assets/js/](assets/js/) — client JS
  - [assets/images/](assets/images/) — images, logos
  - [assets/Docs/](assets/Docs/) — PDFs referenced by study material pages

## Key frontend modules and where to edit

- AI chat widget
  - Code: [assets/js/bot.js](assets/js/bot.js)  
  - Main function: [`getBotResponse`](assets/js/bot.js) — basic rule-based responses. Edit logic/messages here.
  - Chat DOM wiring and send logic live in the same file.

- Study materials loader / catalog
  - Code: [assets/js/studymat.js](assets/js/studymat.js)  
  - Data: array of material objects (name, semester, department, filePath, type). Edit or extend entries here.

- Office staff data & rendering
  - Code: [assets/js/officestaff.js](assets/js/officestaff.js)  
  - Data loader: [`loadOfficeStaffData`](assets/js/officestaff.js). Local fallback data is stored here and used to populate [officestaff.html](officestaff.html).

- Department pages dynamic features
  - Code: [assets/js/departments.js](assets/js/departments.js)  
  - Functions: [`initDepartmentTimeline`](assets/js/departments.js), [`initProjectShowcase`](assets/js/departments.js) — both read from localStorage to populate timelines and project showcases.

- Navigation & common UI
  - Code: [assets/js/nav.js](assets/js/nav.js)
  - Styles: [assets/css/nav.css](assets/css/nav.css)

Other page-specific JS files:
- [assets/js/workshop.js](assets/js/workshop.js) — workshops page
- [assets/js/gallery.js](assets/js/gallery.js) — gallery interactions
- [assets/js/faculty.js](assets/js/faculty.js) — faculty listing modal
- [assets/js/officestaff.js](assets/js/officestaff.js) — office staff (already linked above)

## Where to update content

- Static copy/text/images: edit the relevant HTML file in project root (examples above).
- Styles: edit CSS under [assets/css/](assets/css/).
- Data lists (study materials, staff, projects, timeline): edit the corresponding JS list in:
  - [assets/js/studymat.js](assets/js/studymat.js)
  - [assets/js/officestaff.js](assets/js/officestaff.js)
  - [assets/js/departments.js](assets/js/departments.js)

## Deployment

This is a static site. Deploy options:
- GitHub Pages: push to repo and enable Pages.
- Any static hosting (Netlify, Vercel, Surge, S3 + CloudFront).
- Ensure relative paths to `assets/` remain valid.

## Developer notes

- Many pages rely on client-side initialization on DOMContentLoaded. Check console for logs if a page appears blank.
- Bot is rule-based only — see [`getBotResponse`](assets/js/bot.js).
- LocalStorage keys used:
  - `departmentTimeline` (used by [`initDepartmentTimeline`](assets/js/departments.js))
  - `departmentProjects` (used by [`initProjectShowcase`](assets/js/departments.js))
  - `staff` (used by [`loadOfficeStaffData`](assets/js/officestaff.js))
  - Study-materials are hardcoded in [assets/js/studymat.js].

## Helpful links (files referenced above)

- [index.html](index.html)  
- [about.html](about.html)  
- [studymat.html](studymat.html) — uses [assets/js/studymat.js](assets/js/studymat.js)  
- [workshops.html](workshops.html) — uses [assets/js/workshop.js](assets/js/workshop.js)  
- [officestaff.html](officestaff.html) — uses [assets/js/officestaff.js](assets/js/officestaff.js)  
- [electrical.html](electrical.html), [electronics.html](electronics.html), [mechanical.html](mechanical.html), [civil.html](civil.html), [It.html](It.html)  
- [assets/js/bot.js](assets/js/bot.js) — see [`getBotResponse`](assets/js/bot.js)  
- [assets/js/departments.js](assets/js/departments.js) — see [`initDepartmentTimeline`](assets/js/departments.js) and [`initProjectShowcase`](assets/js/departments.js)  
- [assets/css/departments.css](assets/css/departments.css)  
- [assets/css/studymat.css](assets/css/studymat.css)  
- [assets/css/nav.css](assets/css/nav.css)  

## Contributing

- Edit HTML/CSS/JS directly. Keep paths relative.
- If adding new static assets, place them under `assets/images/`, `assets/Docs/` or `assets/video/` and update references.

## License & contact

- Add your preferred license and maintainer contact at top of this file.
