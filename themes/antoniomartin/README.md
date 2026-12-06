# Antonio Martin WordPress theme v1.0.0

Upgrade the existing theme folder with this package. Back up local edits first. The classic PHP theme retains the blog and project cards and adds About, Experience, Education, Contact and configurable professional links. Create published pages with slugs `about` and `contact` to use their dedicated templates. Configure the original logo under Appearance > Customize > Site Identity and links under Professional identity. Empty social links are not rendered. The original logo asset and exact social URLs were not supplied. No contact form or GitHub sync yet. `inc/profile.php` contains the local profile and exposes the `am_professional_profile` filter for future integration. The CV page remains a normal WordPress page. PHP lint is not a substitute for WordPress runtime testing. Test locally before deployment.

## v1.0.0 — Homepage header

- Appearance → Customize → Header Image: upload a background image (1920 × 650 recommended).
- Site Identity: set the site title and tagline.
- Header Settings: configure minimum height, image overlay, tagline background opacity, tag corner radius and visibility.
- All post tags (including empty tags) are linked to their archives. Colors are stable by term ID and repeat across a twelve-color palette.
- The header is homepage-only; on narrow screens tags move below the identity. Height expands when content requires it.

## Professional contact icons

Inline SVG icons accompany configured LinkedIn, GitHub and email links in the contact section and footer.
