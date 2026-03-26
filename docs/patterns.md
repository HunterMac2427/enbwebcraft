# ENB Webcraft — Code Patterns & Conventions

## CSS Class Naming
All classes use the `enb-` prefix:
- Header: `.enb-header`, `.enb-header-inner`, `.enb-logo`, `.enb-nav`, `.enb-nav-links`, `.enb-cta`
- Footer: `.enb-footer`, `.enb-footer-inner`, `.enb-footer-brand`, `.enb-footer-col`
- Sections: `.enb-hero`, `.enb-problem`, `.enb-approach`, `.enb-services`, `.enb-process`, `.enb-portfolio`, `.enb-testimonials`, `.enb-about`, `.enb-final-cta`
- Utilities: `.enb-wrapper`, `.enb-label`, `.enb-btn`, `.enb-btn--primary`, `.enb-btn--outline`, `.enb-btn--ghost`
- Cards: `.enb-card`, `.enb-card-icon`, `.enb-card-title`, `.enb-card-body`

## Section Background Alternation
- Primary sections: `#FFFFFF`
- Alt sections: `#F8F9FA` (uses `.enb-section--alt` class)
- Dark sections: `#1B1F2B` (portfolio — uses `.enb-section--dark` class)
- Warm sections: `#FFF8F0` (testimonials, final CTA — uses `.enb-section--warm` class)

## Layout Patterns
- **Max content width:** 1200px (`.enb-wrapper`)
- **Section padding:** `96px 48px` desktop, `64px 32px` tablet, `48px 20px` mobile
- **Grid layouts:** CSS Grid for multi-column (services 3-col, process 3-col, portfolio 2-col)
- **Cards:** `background: #FFFFFF`, `border: 1px solid #E5E7EB`, `border-radius: 12px`, `padding: 40px 32px`
- **Cards on dark:** `background: rgba(255,255,255,0.05)`, `border: 1px solid rgba(255,255,255,0.1)`

## Section Label Pattern
```css
.enb-label {
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.15em;
    color: #D97B2B;
    margin-bottom: 16px;
}
```

## Responsive Breakpoints
```css
@media (max-width: 1024px) {
    /* Tablet: wrapper padding 32px, reduced font sizes */
    .enb-hero h1 { font-size: 42px; }
    .enb-section h2 { font-size: 32px; }
    .enb-services-grid { grid-template-columns: 1fr; gap: 24px; }
}
@media (max-width: 767px) {
    /* Mobile: single column everything, buttons full-width */
    .enb-hero h1 { font-size: 32px; }
    .enb-section h2 { font-size: 26px; }
    .enb-process-steps { grid-template-columns: 1fr; }
    .enb-btn { width: 100%; max-width: 340px; }
    .enb-hero-buttons { flex-direction: column; align-items: center; }
}
```

## Header Pattern
```css
.enb-header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
    padding: 0 48px;
    height: 72px;
}
```

## Button Pattern
```css
.enb-btn--primary {
    background: linear-gradient(135deg, #E8A84C, #D97B2B);
    color: #FFFFFF;
    font-size: 15px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    padding: 16px 36px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}
.enb-btn--primary:hover {
    background: linear-gradient(135deg, #D97B2B, #B5621E);
    box-shadow: 0 8px 24px rgba(217, 123, 43, 0.3);
    transform: translateY(-2px);
}
```

## Flame Gradient Accent
For decorative bars, icon backgrounds, or accent elements:
```css
.enb-flame-gradient {
    background: linear-gradient(135deg, #E8A84C 0%, #D97B2B 50%, #B5621E 100%);
}
```

## Shadow Elevation
```css
.enb-card {
    box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.enb-card:hover {
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transform: translateY(-4px);
}
```

## Smooth Scroll (for one-page nav)
```css
html {
    scroll-behavior: smooth;
    scroll-padding-top: 80px; /* accounts for sticky header */
}
```

## Responsive Images
```css
img {
    max-width: 100%;
    height: auto;
    display: block;
}
```

## Known Fixes
- `display: block` spans for line breaks: always set `line-height`, `margin: 0`, `padding: 0`
- Mobile: revert `display: block` spans to `display: inline` for natural reflow
- Google Maps iframes: always use embed URL, never regular maps link
- Sticky header: account for height in scroll-padding-top
