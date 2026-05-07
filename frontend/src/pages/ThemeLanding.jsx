import React from "react";
import { Download, Music2, Calendar, Disc3, Users, Newspaper, Palette, Code2, Box, Check } from "lucide-react";

const ThemeLanding = () => {
  const downloadUrl = `${process.env.PUBLIC_URL || ""}/downloads/stiband_flow.zip`;
  const previewUrl = `${process.env.PUBLIC_URL || ""}/downloads/stiband_flow-preview.png`;

  const features = [
    { icon: Calendar, title: "Tour Dates CPT", desc: "Custom post type with date, venue, city, and ticket URL fields. Auto-sorted by upcoming date." },
    { icon: Disc3, title: "Albums CPT", desc: "Discography with release year, streaming URL, and per-album tracklist. Genre taxonomy included." },
    { icon: Users, title: "Band Page Section", desc: "Pull bio from the page slug `the-band` straight into the homepage. Includes featured image." },
    { icon: Newspaper, title: "News & Blog", desc: "Latest 3 posts on homepage, full archive, single post template, threaded comments." },
    { icon: Palette, title: "Customizer", desc: "Hero text/image, accent color, social/streaming links, footer copy — all live in Appearance → Customize." },
    { icon: Code2, title: "Translation-ready", desc: "Text domain `stiband-flow`, all strings escaped & localized. GPL v2 licensed." },
  ];

  const sections = [
    "Hero with overlay menu, eyebrow, big display title, dual CTAs",
    "Tour dates list with date stamp, venue, city, ticket button",
    "New album spotlight (latest album auto-pulled)",
    "Full discography grid (responsive 4 → 3 → 2 columns)",
    "The band — auto-pulled from page with slug 'the-band'",
    "Latest news / blog post grid",
    "Footer with 4 widget areas, social icons, footer menu",
  ];

  return (
    <div data-testid="theme-landing" className="sf-page-root">
      {/* Hero */}
      <section className="sf-hero-section">
        <div className="sf-noise" aria-hidden="true" />
        <div className="sf-container">
          <div className="sf-eyebrow" data-testid="hero-eyebrow">WORDPRESS THEME · v1.0.0</div>
          <h1 className="sf-display" data-testid="hero-title">
            STIBAND<br />FLOW
          </h1>
          <p className="sf-lead" data-testid="hero-lead">
            A bold WordPress theme for musicians, bands & labels. Inspired by the structure of SiteOrigin&apos;s Bandit pack — built from scratch as a stand-alone theme with custom post types, full Customizer support, and a hand-crafted dark editorial layout.
          </p>
          <div className="sf-cta-row">
            <a
              href={downloadUrl}
              className="sf-btn sf-btn-primary"
              download="stiband_flow.zip"
              data-testid="download-zip-button"
            >
              <Download size={18} />
              <span>Download Theme (.zip)</span>
            </a>
            <a href="#install" className="sf-btn sf-btn-outline" data-testid="install-link">
              <Box size={18} />
              <span>Installation Guide</span>
            </a>
          </div>
          <div className="sf-meta-row" data-testid="meta-row">
            <span><Check size={14} /> 22 files · 92 KB</span>
            <span><Check size={14} /> WordPress 5.8+</span>
            <span><Check size={14} /> PHP 7.4+</span>
            <span><Check size={14} /> GPL v2</span>
          </div>
        </div>
      </section>

      {/* Preview */}
      <section className="sf-section sf-preview-section">
        <div className="sf-container">
          <div className="sf-section-num">01 · PREVIEW</div>
          <h2 className="sf-section-title">What it looks like</h2>
          <div className="sf-preview-frame" data-testid="theme-preview">
            <img src={previewUrl} alt="Stiband Flow theme preview" />
          </div>
        </div>
      </section>

      {/* Sections list */}
      <section className="sf-section sf-sections-section">
        <div className="sf-container sf-grid-2">
          <div>
            <div className="sf-section-num">02 · LAYOUT</div>
            <h2 className="sf-section-title">Front-page sections</h2>
            <p className="sf-muted">
              The front-page template assembles a one-page site from your Tours, Albums, blog posts, and a "The Band" page — no page-builder plugin required.
            </p>
          </div>
          <ul className="sf-sections-list" data-testid="sections-list">
            {sections.map((s, i) => (
              <li key={i}>
                <span className="sf-num-pill">{String(i + 1).padStart(2, "0")}</span>
                <span>{s}</span>
              </li>
            ))}
          </ul>
        </div>
      </section>

      {/* Features */}
      <section className="sf-section sf-features-section">
        <div className="sf-container">
          <div className="sf-section-num sf-center">03 · FEATURES</div>
          <h2 className="sf-section-title sf-center">Built like a real theme</h2>
          <div className="sf-feature-grid" data-testid="feature-grid">
            {features.map((f, i) => (
              <div key={i} className="sf-feature-card" data-testid={`feature-${i}`}>
                <div className="sf-feature-icon"><f.icon size={22} /></div>
                <h3>{f.title}</h3>
                <p>{f.desc}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Install */}
      <section className="sf-section sf-install-section" id="install">
        <div className="sf-container">
          <div className="sf-section-num">04 · INSTALL</div>
          <h2 className="sf-section-title">Installation in 60 seconds</h2>

          <ol className="sf-steps" data-testid="install-steps">
            <li>
              <span className="sf-step-num">1</span>
              <div>
                <h4>Download the ZIP</h4>
                <p>Click the download button above to get <code>stiband_flow.zip</code>.</p>
              </div>
            </li>
            <li>
              <span className="sf-step-num">2</span>
              <div>
                <h4>Upload to WordPress</h4>
                <p>In your admin, go to <code>Appearance → Themes → Add New → Upload Theme</code>. Choose the ZIP and click <strong>Install Now</strong>, then <strong>Activate</strong>.</p>
              </div>
            </li>
            <li>
              <span className="sf-step-num">3</span>
              <div>
                <h4>Add Tour Dates &amp; Albums</h4>
                <p>Two new menu items appear in the WordPress sidebar: <code>Tours</code> and <code>Albums</code>. Add a few entries — they will populate the homepage automatically.</p>
              </div>
            </li>
            <li>
              <span className="sf-step-num">4</span>
              <div>
                <h4>Create the band page</h4>
                <p>Add a new Page titled <em>The Band</em> with slug <code>the-band</code>. Set a featured image and write your bio. It will appear in section 04 of the homepage.</p>
              </div>
            </li>
            <li>
              <span className="sf-step-num">5</span>
              <div>
                <h4>Customize</h4>
                <p>Open <code>Appearance → Customize</code> to edit hero text, accent color, social/streaming links (Spotify, Apple Music, YouTube, Instagram, TikTok, Bandcamp), and footer copy.</p>
              </div>
            </li>
          </ol>

          <div className="sf-cta-row sf-center">
            <a href={downloadUrl} className="sf-btn sf-btn-primary" download="stiband_flow.zip" data-testid="download-zip-button-bottom">
              <Download size={18} />
              <span>Download stiband_flow.zip</span>
            </a>
          </div>
        </div>
      </section>

      <footer className="sf-footer">
        <div className="sf-container">
          <div className="sf-footer-mark">STIBAND&nbsp;FLOW</div>
          <p className="sf-muted-small">
            Theme name: <code>stiband_flow</code> · Folder name on disk: <code>stiband_flow</code> · Text domain: <code>stiband-flow</code>
          </p>
          <p className="sf-muted-small">Licensed under GPL v2 or later. Original work — does not include any copyrighted assets from third-party themes.</p>
        </div>
      </footer>
    </div>
  );
};

export default ThemeLanding;
