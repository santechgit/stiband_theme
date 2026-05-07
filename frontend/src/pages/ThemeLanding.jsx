import React from "react";
import { Download, Calendar, Disc3, Users, Image as ImageIcon, Music, FileCode, Check, ArrowRight } from "lucide-react";

const ThemeLanding = () => {
  const downloadUrl = `${process.env.PUBLIC_URL || ""}/downloads/stiband_flow.zip`;
  const previewUrl = `${process.env.PUBLIC_URL || ""}/downloads/stiband_flow-preview.png`;

  const features = [
    { icon: Calendar, title: "Tour Dates CPT", desc: "Custom post type with date, venue, city, ticket URL fields. Auto-sorted ascending by upcoming date." },
    { icon: Disc3, title: "Albums CPT", desc: "Discography with release year, streaming URL, per-album tracklist. Genre taxonomy included." },
    { icon: Users, title: "5 Shortcodes", desc: "[stiband_flow_tours] [stiband_flow_new_album] [stiband_flow_albums] [stiband_flow_band] [stiband_flow_news] — drop into any Page Builder cell." },
    { icon: FileCode, title: "Page Builder native", desc: "Real panels_data structures on every page. Drag, drop, edit rows directly in SiteOrigin Page Builder." },
    { icon: ImageIcon, title: "STIBANDFLOW admin menu", desc: "Top-level sidebar menu with Dashboard, Install Demo, Delete Demo, Tours, Albums, Customizer & Menus shortcuts — everything one click away." },
    { icon: Music, title: "Black/white minimal", desc: "Lato light + bold, outlined buttons, alternating black ↔ white sections. No accent colour, no gradients." },
  ];

  const pages = [
    { num: "01", name: "Home", desc: "Hero · Tour · Album · Discography · Band · News" },
    { num: "02", name: "Tour Guide", desc: "Hero · Full tour-dates list with tickets" },
    { num: "03", name: "New Release", desc: "Hero · Latest album spotlight · Other releases" },
    { num: "04", name: "The Band", desc: "Hero · Bio + image · Upcoming shows" },
    { num: "05", name: "The Music", desc: "Hero · Full discography grid" },
    { num: "06", name: "The Gallery", desc: "Hero · 3-column photo grid placeholder" },
  ];

  return (
    <div data-testid="theme-landing" className="sf-page-root">
      {/* Hero */}
      <section className="sf-hero-section">
        <div className="sf-container">
          <div className="sf-eyebrow" data-testid="hero-eyebrow">WORDPRESS THEME · v1.0.0 · GPL</div>
          <h1 className="sf-display" data-testid="hero-title">
            THIS IS<br /><strong>STIBAND FLOW</strong>
          </h1>
          <p className="sf-lead" data-testid="hero-lead">
            BANDIT-STYLE WORDPRESS THEME · BLACK &amp; WHITE MINIMAL · FULL SITEORIGIN PAGE BUILDER · 6 PRE-BUILT PAGES
          </p>
          <div className="sf-cta-row">
            <a
              href={downloadUrl}
              className="sf-btn"
              download="stiband_flow.zip"
              data-testid="download-zip-button"
            >
              <Download size={14} />
              <span>Download Theme</span>
            </a>
            <a href="#install" className="sf-btn" data-testid="install-link">
              <span>Installation</span>
              <ArrowRight size={14} />
            </a>
          </div>
          <div className="sf-meta-row" data-testid="meta-row">
            <span><Check size={12} /> 35 files</span>
            <span><Check size={12} /> 82 KB</span>
            <span><Check size={12} /> WP 5.8+</span>
            <span><Check size={12} /> PHP 7.4+</span>
            <span><Check size={12} /> Page Builder ready</span>
          </div>
        </div>
      </section>

      {/* Preview */}
      <section className="sf-section">
        <div className="sf-container">
          <div className="sf-section-num sf-center">PREVIEW</div>
          <h2 className="sf-section-title sf-center"><strong>WHAT IT</strong> LOOKS LIKE</h2>
          <div className="sf-preview-frame" data-testid="theme-preview">
            <img src={previewUrl} alt="Stiband Flow theme preview" />
          </div>
        </div>
      </section>

      {/* 6 Pages */}
      <section className="sf-section sf-section--light">
        <div className="sf-container">
          <div className="sf-section-num sf-center">SIX PAGES</div>
          <h2 className="sf-section-title sf-center"><strong>BUILT WITH</strong> SITEORIGIN PAGE BUILDER</h2>
          <p className="sf-muted" style={{ textAlign: "center", margin: "0 auto 0", maxWidth: 580 }}>
            Each page ships as a real Page Builder layout — full-stretched rows, custom row styles, drag-and-drop ready.
            One click in <code>Appearance → Stiband Demo</code> creates them all.
          </p>
          <div className="sf-pages-grid" data-testid="pages-grid">
            {pages.map((p) => (
              <div key={p.num} className="sf-page-card" data-testid={`page-${p.num}`}>
                <div className="sf-page-card__num">{p.num}</div>
                <div className="sf-page-card__name">{p.name}</div>
                <p className="sf-page-card__desc">{p.desc}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Features */}
      <section className="sf-section">
        <div className="sf-container">
          <div className="sf-section-num sf-center">UNDER THE HOOD</div>
          <h2 className="sf-section-title sf-center"><strong>BUILT</strong> LIKE A REAL THEME</h2>
          <div className="sf-feature-grid" data-testid="feature-grid">
            {features.map((f, i) => (
              <div key={i} className="sf-feature-card" data-testid={`feature-${i}`}>
                <div className="sf-feature-icon"><f.icon size={20} /></div>
                <h3>{f.title}</h3>
                <p>{f.desc}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Install */}
      <section className="sf-section sf-section--light" id="install">
        <div className="sf-container">
          <div className="sf-section-num sf-center">INSTALL</div>
          <h2 className="sf-section-title sf-center"><strong>FIVE STEPS · </strong>TWO MINUTES</h2>

          <ol className="sf-steps" data-testid="install-steps">
            <li>
              <span className="sf-step-num">01</span>
              <div>
                <h4>Download the ZIP</h4>
                <p>Click the download button to get <code>stiband_flow.zip</code> (82 KB).</p>
              </div>
            </li>
            <li>
              <span className="sf-step-num">02</span>
              <div>
                <h4>Upload to WordPress</h4>
                <p>WP admin: <code>Appearance → Themes → Add New → Upload Theme</code>. Choose the ZIP, click Install Now, then Activate.</p>
              </div>
            </li>
            <li>
              <span className="sf-step-num">03</span>
              <div>
                <h4>Install SiteOrigin Page Builder</h4>
                <p>The theme dashboard offers a one-click install link. The Widgets Bundle plugin is also recommended.</p>
              </div>
            </li>
            <li>
              <span className="sf-step-num">04</span>
              <div>
                <h4>Open the STIBANDFLOW menu</h4>
                <p>A new top-level <code>STIBANDFLOW</code> menu appears in your WordPress sidebar. Open it and click <strong>Install Demo Content</strong>. All six pages, six tour dates, four albums (with tracklists & cover art), three news posts, the primary navigation menu, and the static front page are created in one click. A <strong>Delete Demo Content</strong> button is included for a clean rollback whenever you want.</p>
              </div>
            </li>
            <li>
              <span className="sf-step-num">05</span>
              <div>
                <h4>Edit anything in Page Builder</h4>
                <p>Open any page and click the <strong>Page Builder</strong> tab to drag, drop, edit, or remove rows. Use shortcodes <code>[stiband_flow_tours]</code>, <code>[stiband_flow_albums]</code>, etc. inside any Custom HTML widget.</p>
              </div>
            </li>
          </ol>

          <div className="sf-cta-row sf-center">
            <a href={downloadUrl} className="sf-btn" download="stiband_flow.zip" data-testid="download-zip-button-bottom">
              <Download size={14} />
              <span>Download stiband_flow.zip</span>
            </a>
          </div>
        </div>
      </section>

      <footer className="sf-footer">
        <div className="sf-container">
          <div className="sf-footer-mark">STIBAND FLOW</div>
          <p className="sf-muted-small">
            FOLDER: <code>stiband_flow</code> · TEXT DOMAIN: <code>stiband-flow</code> · LICENSE: GPL v2 or later
          </p>
          <p className="sf-muted-small">
            ORIGINAL WORK · NO COPYRIGHTED ASSETS BUNDLED
          </p>
        </div>
      </footer>
    </div>
  );
};

export default ThemeLanding;
