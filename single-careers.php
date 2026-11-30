<?php
/**
 * Template Name: Single Career
 * Template Post Type: page
 *
 * Single Career Opportunity Detail: VPDL
 * Description: Dedicated position dossier, specification profile, and application gateway for VPDL.
 *
 * @package VPDL_Theme
 */

// 1. Role Registry & Fallback Database
$roles = array(
  'structural-engineer' => array(
    'id'             => 'structural-engineer',
    'title'          => 'Senior / Chartered Structural Design Engineer',
    'discipline'     => 'Structural Design Management (SDM)',
    'discipline_tag' => 'tag-blue',
    'ref_code'       => 'SDM-2026-01',
    'location'       => 'Newport / Bristol Hub · Hybrid',
    'type'           => 'Full-Time (Permanent)',
    'experience'     => '5+ Years UK Practice',
    'remuneration'   => '£45,000 – £58,000 + Benefits',
    'posted'         => '15 January 2026',
    'lead'           => 'Lead technical structural calculations, Eurocode member sizing, and construction detail drafting for residential extensions, basement alterations, steel box-frames, and commercial conversions up to RIBA Stage 4.',
    'overview'       => 'Working directly alongside our founder and lead consultant (25+ years experience) and multidisciplinary planning and architectural teams, you will act as technical signatory on general arrangement markups, calculation books, and statutory Building Control packages submitted to local councils and approved inspectors.',
    'responsibilities' => array(
      'Authoring comprehensive structural calculation books in accordance with BS EN 1990, 1991, 1992, and 1993 (Eurocodes).',
      'Designing steelwork arrangements including Universal Beams (UB), Universal Columns (UC), parallel flange channels, and rigid moment frames.',
      'Sizing concrete padstones, spreader plates, ground-bearing slabs, pile caps, and sequential bay underpinning schedules.',
      'Liaising directly with local authority Building Control officers and private registered building control approvers (RBCAs) to resolve statutory queries.',
      'Conducting staged on-site structural inspections alongside project managers to verify steel placement, bolt torque, and padstone bearing prior to boarding.'
    ),
    'requirements' => array(
      'BEng, MEng, or MSc in Civil / Structural Engineering from an accredited UK institution.',
      'Chartered or actively working toward chartership with IStructE or ICE.',
      'Minimum 5 years of verifiable UK design office experience handling domestic extensions and commercial refurbishment.',
      'Demonstrated proficiency in MasterSeries, Tekla Tedds, or IDEA StatiCa alongside AutoCAD.',
      'Thorough working knowledge of Approved Document A (Structure) and Approved Document B (Fire Safety interactions).'
    )
  ),

  'planning-consultant' => array(
    'id'             => 'planning-consultant',
    'title'          => 'Chartered Town Planning Consultant & PDM Lead',
    'discipline'     => 'Planning Design Management (PDM)',
    'discipline_tag' => 'tag-red',
    'ref_code'       => 'PDM-2026-02',
    'location'       => 'London / Newport Studio · Hybrid',
    'type'           => 'Full-Time',
    'experience'     => '3+ Years Planning Practice',
    'remuneration'   => '£38,000 – £48,000 + Bonus',
    'posted'         => '22 January 2026',
    'lead'           => 'Lead statutory planning appraisals, lawful development certificate applications, and local authority negotiations across Wales, Bristol, London, and Northern England.',
    'overview'       => 'As part of our PDM division, you will manage projects from initial site constraint mapping through to formal Planning Committee presentations and written appeal representations, unlocking maximum development value for residential and commercial clients.',
    'responsibilities' => array(
      'Authoring robust Planning Statements, Design & Access Statements (DAS), and Heritage Impact Assessments.',
      'Managing householder, full planning, and Class MA prior approval submissions via the Planning Portal.',
      'Advising clients on Permitted Development thresholds under GPDO 2015 and securing Certificates of Lawfulness.',
      'Negotiating Section 106 agreements, Community Infrastructure Levy (CIL) exemptions, and pre-commencement condition discharges.'
    ),
    'requirements' => array(
      'Degree or postgraduate qualification in Town & Country Planning accredited by the RTPI.',
      'MRTPI chartered status (or nearing completion of APC).',
      'Minimum 3 years post-qualification experience within a UK private consultancy or Local Planning Authority.',
      'Deep fluency in English and Welsh planning policy frameworks (NPPF, Future Wales, and local development plans).'
    )
  ),

  'architectural-designer' => array(
    'id'             => 'architectural-designer',
    'title'          => 'Architectural Designer & 3D Visualiser',
    'discipline'     => 'Architectural Design (ARC)',
    'discipline_tag' => 'tag-purple',
    'ref_code'       => 'ARC-2026-03',
    'location'       => 'London / South Wales Studio',
    'type'           => 'Full-Time',
    'experience'     => '2+ Years Technical Architecture',
    'remuneration'   => '£32,000 – £42,000',
    'posted'         => '02 February 2026',
    'lead'           => 'Produce 1:50 general arrangement plans, photorealistic 3D visual concepts, and 1:20 technical Building Regulations construction packs up to RIBA Stage 4.',
    'overview'       => 'Collaborating closely with our structural and planning teams, you will turn spatial concepts into buildable, structurally pre-coordinated schemes that eliminate variations during contractor procurement.',
    'responsibilities' => array(
      'Developing 3D digital massing models and presentation visualisations for client reviews and planning advocacy.',
      'Drafting detailed 1:50 floor plans, roof geometries, and contextual streetscene elevations.',
      'Authoring 1:20 technical construction details showing thermal U-values (Part L) and acoustic floor separations (Part E).',
      'Conducting laser-measured surveys and translating point-cloud data into accurate CAD drawings.'
    ),
    'requirements' => array(
      'Part 2 architectural qualification (or equivalent architectural technology degree).',
      'High proficiency in Revit, AutoCAD, SketchUp, and Lumion/V-Ray.',
      'Demonstrated portfolio of completed UK residential extensions, conversions, or commercial fit-outs.'
    )
  )
);

// Determine Role from Query String
$requested_id = isset($_GET['id']) ? sanitize_key(wp_unslash($_GET['id'])) : 'structural-engineer';
$role         = isset($roles[$requested_id]) ?$roles[$requested_id] :$roles['structural-engineer'];
$current_url  = add_query_arg('id',$role['id'], home_url('/career-single'));

get_header();
?>

  <!-- Schema.org JSON-LD Structured Data: Dynamic JobPosting -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "BreadcrumbList",
        "@id": "<?php echo esc_url($current_url . '#breadcrumb'); ?>",
        "itemListElement": [
          { "@type": "ListItem", "position": 1, "name": "Home", "item": "<?php echo esc_url(home_url('/')); ?>" },
          { "@type": "ListItem", "position": 2, "name": "Careers", "item": "<?php echo esc_url(home_url('/careers')); ?>" },
          { "@type": "ListItem", "position": 3, "name": "<?php echo esc_js($role['title']); ?>", "item": "<?php echo esc_url($current_url); ?>" }
        ]
      },
      {
        "@type": "JobPosting",
        "title": "<?php echo esc_js($role['title']); ?>",
        "description": "<?php echo esc_js($role['lead']); ?>",
        "identifier": {
          "@type": "PropertyValue",
          "name": "Volume Planning & Developments Ltd",
          "value": "<?php echo esc_js($role['ref_code']); ?>"
        },
        "datePosted": "<?php echo esc_js($role['posted']); ?>",
        "employmentType": "FULL_TIME",
        "hiringOrganization": {
          "@type": "Organization",
          "name": "Volume Planning & Developments Ltd",
          "sameAs": "<?php echo esc_url(home_url('/')); ?>"
        },
        "jobLocation": {
          "@type": "Place",
          "address": {
            "@type": "PostalAddress",
            "addressLocality": "<?php echo esc_js($role['location']); ?>",
            "addressCountry": "GB"
          }
        }
      }
    ]
  }
  </script>

  <!-- =========================================================
       SINGLE CAREER ROLE DOSSIER
       ========================================================= -->
  <main class="single-career-wrapper">

    <!-- Top Ambient Backdrop -->
    <div class="career-top-backdrop">
      <!-- Centered Breadcrumbs -->
      <div class="breadcrumb-section">
        <div class="container breadcrumb-container">
          <nav class="breadcrumb-glass" aria-label="<?php esc_attr_e('Breadcrumb', 'vpdl-theme'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
              Home
            </a>
            <span class="separator" aria-hidden="true">/</span>
            <a href="<?php echo esc_url(home_url('/careers')); ?>">Careers</a>
            <span class="separator" aria-hidden="true">/</span>
            <span class="current" aria-current="page"><?php echo esc_html($role['title']); ?></span>
          </nav>
        </div>
      </div>

      <!-- Hero Header -->
      <section class="career-hero centered-hero">
        <div class="container hero-container" data-reveal>
          <h1><?php echo esc_html($role['title']); ?></h1>
          <p class="career-hero-lead"><?php echo esc_html($role['lead']); ?></p>
        </div>
      </section>
    </div>

    <!-- Main Workspace Layout -->
    <section class="container single-career-main-section">
      <div class="single-career-grid" data-reveal>

        <!-- Left Column: Detailed Specification Dossier -->
        <article class="career-spec-panel">

          <!-- Key Metrics Pill Ribbon -->
          <div class="spec-metrics-ribbon">
            <div class="metric-node">
              <span class="metric-title">Location</span>
              <strong><?php echo esc_html($role['location']); ?></strong>
            </div>
            <div class="metric-node">
              <span class="metric-title">Employment Basis</span>
              <strong><?php echo esc_html($role['type']); ?></strong>
            </div>
            <div class="metric-node">
              <span class="metric-title">Experience Level</span>
              <strong><?php echo esc_html($role['experience']); ?></strong>
            </div>
            <div class="metric-node">
              <span class="metric-title">Remuneration</span>
              <strong class="text-brand-red"><?php echo esc_html($role['remuneration']); ?></strong>
            </div>
          </div>

          <!-- Role Overview -->
          <div class="spec-section">
            <div class="spec-section-header">
              <span class="mono-idx">01</span>
              <h2>Practice Context &amp; Purpose</h2>
            </div>
            <p><?php echo esc_html($role['overview']); ?></p>
          </div>

          <!-- Responsibilities -->
          <div class="spec-section">
            <div class="spec-section-header">
              <span class="mono-idx">02</span>
              <h2>Core Responsibilities &amp; Deliverables</h2>
            </div>
            <ul class="spec-checklist">
              <?php foreach ($role['responsibilities'] as$resp) : ?>
                <li>
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><?php echo esc_html($resp); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <!-- Candidate Requirements -->
          <div class="spec-section">
            <div class="spec-section-header">
              <span class="mono-idx">03</span>
              <h2>Experience &amp; Technical Capabilities</h2>
            </div>
            <ul class="spec-checklist">
              <?php foreach ($role['requirements'] as$req) : ?>
                <li>
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><?php echo esc_html($req); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <!-- Bottom Action Prompt -->
          <div class="spec-action-callout">
            <div>
              <h3>Ready to Join Our Practice?</h3>
              <p>Applications are reviewed directly by our founders and practice directors with absolute confidentiality.</p>
            </div>
            <button type="button" class="btn-brand-submit btn-career-cta open-apply-modal-btn">
              <span>Apply for this Position</span>
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </button>
          </div>

        </article>

        <!-- Right Column: Sticky Navigation & Practice Sidebar -->
        <aside class="career-sidebar">

          <!-- Sticky Snapshot Box -->
          <div class="sidebar-action-card">
            <span class="box-kicker">Candidate Gateway</span>
            <h4>Apply for this Role</h4>
            <p>Direct applications are processed directly by our directorate team within 5 business days.</p>

            <button type="button" class="btn-brand-submit btn-career-cta w-100 open-apply-modal-btn">
              <span>Start Application</span>
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
            </button>

            <div class="sidebar-contact-note">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
              <span>Enquiries: <a href="mailto:vpdl.uk@gmail.com">vpdl.uk@gmail.com</a></span>
            </div>
          </div>

          <!-- Other Active Opportunities -->
          <div class="sidebar-roles-box">
            <h4>Other Open Roles</h4>
            <nav class="sidebar-roles-list">
              <?php foreach ($roles as $rKey =>$rData) : ?>
                <a href="<?php echo esc_url(add_query_arg('id', $rKey, home_url('/career-single'))); ?>" class="<?php echo $rKey ===$role['id'] ? 'is-active' : ''; ?>">
                  <div>
                    <strong><?php echo esc_html($rData['title']); ?></strong>
                    <small><?php echo esc_html($rData['location']); ?></small>
                  </div>
                  <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </a>
              <?php endforeach; ?>
            </nav>
          </div>

        </aside>

      </div>
    </section>

    <!-- Modal Application Overlay -->
    <div id="applyModal" class="career-modal-backdrop" aria-hidden="true" role="dialog" aria-labelledby="modalRoleTitle">
      <div class="career-modal-window">
        <div class="modal-header">
          <div>
            <h3 id="modalRoleTitle"><?php echo esc_html($role['title']); ?></h3>
          </div>
          <button type="button" class="modal-close-btn" id="closeApplyModal" aria-label="<?php esc_attr_e('Close Application Window', 'vpdl-theme'); ?>">&times;</button>
        </div>

        <form id="singleCareerApplyForm" method="POST" action="<?php echo esc_url(home_url('/contact')); ?>" enctype="multipart/form-data">
          <input type="hidden" name="applied_position" value="<?php echo esc_attr($role['title']); ?>">
          <input type="hidden" name="position_ref" value="<?php echo esc_attr($role['ref_code']); ?>">

          <div class="modal-form-grid">
            <div>
              <label class="form-label" for="appName">Full Name <span class="required-star">*</span></label>
              <input class="form-control" type="text" id="appName" name="applicant_name" required placeholder="e.g. John Doe">
            </div>

            <div>
              <label class="form-label" for="appEmail">Email Address <span class="required-star">*</span></label>
              <input class="form-control" type="email" id="appEmail" name="applicant_email" required placeholder="john@example.com">
            </div>

            <div>
              <label class="form-label" for="appPhone">Phone Number <span class="required-star">*</span></label>
              <input class="form-control" type="tel" id="appPhone" name="applicant_phone" required placeholder="+44 7123 456789">
            </div>

            <div>
              <label class="form-label" for="appLocation">Notice Period &amp; Location</label>
              <input class="form-control" type="text" id="appLocation" name="applicant_location" placeholder="e.g. 1 Month / Bristol">
            </div>

            <div class="modal-field-full">
              <label class="form-label" for="appCover">Brief Note / Practice Background</label>
              <textarea class="form-control" id="appCover" name="applicant_notes" rows="3" placeholder="Briefly highlight your experience with UK Eurocodes, Planning Portal, or project coordination..."></textarea>
            </div>

            <div class="modal-field-full">
              <label class="form-label" for="appLink">CV / Portfolio Web Link (LinkedIn, Drive, Dropbox)</label>
              <input class="form-control" type="url" id="appLink" name="applicant_link" placeholder="https://linkedin.com/in/... or portfolio URL">
            </div>

            <div class="modal-field-full mt-6">
              <button type="submit" id="btnSubmitModal" class="btn-brand-submit btn-career-cta w-100">
                <span id="btnModalText">Submit Application to Practice Directors</span>
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
              </button>
            </div>
          </div>

          <div id="modalSuccessAlert" class="form-status-alert is-hidden" role="status" aria-live="polite">
            Thank you. Your candidate dossier has been forwarded directly to our directors. We will contact you following technical review.
          </div>
        </form>
      </div>
    </div>

  </main>

<?php get_footer(); ?>