document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // =========================================================
  // 1. HEADER ELEVATION & SCROLL OFFSET
  // =========================================================
  const vpdlMasterHeader = document.getElementById('vpdlSiteHeaderMaster');
  const vpdlScrollThreshold = 38;

  function vpdlOnScroll() {
    if (!vpdlMasterHeader) return;
    if (window.pageYOffset > vpdlScrollThreshold) {
      vpdlMasterHeader.classList.add('vpdl-is-scrolled');
    } else {
      vpdlMasterHeader.classList.remove('vpdl-is-scrolled');
    }
  }

  window.addEventListener('scroll', vpdlOnScroll, { passive: true });
  vpdlOnScroll();

  // =========================================================
  // 2. MOBILE DRAWER CONTROLS
  // =========================================================
  const vpdlOpenBtn = document.getElementById('vpdlMobileMenuOpen');
  const vpdlCloseBtn = document.getElementById('vpdlMobileMenuClose');
  const vpdlDrawer = document.getElementById('vpdlMobileDrawer');
  const vpdlBackdrop = document.getElementById('vpdlMobileDrawerBackdrop');
  const vpdlMobileLinks = document.querySelectorAll('.vpdl-mobile-link, .vpdl-mobile-menu-list a');

  function vpdlOpenDrawer() {
    if (!vpdlDrawer) return;
    vpdlDrawer.classList.add('vpdl-is-open');
    vpdlDrawer.setAttribute('aria-hidden', 'false');
    if (vpdlBackdrop) vpdlBackdrop.classList.add('vpdl-active');
    if (vpdlOpenBtn) vpdlOpenBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function vpdlCloseDrawer() {
    if (!vpdlDrawer) return;
    vpdlDrawer.classList.remove('vpdl-is-open');
    vpdlDrawer.setAttribute('aria-hidden', 'true');
    if (vpdlBackdrop) vpdlBackdrop.classList.remove('vpdl-active');
    if (vpdlOpenBtn) vpdlOpenBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  if (vpdlOpenBtn) vpdlOpenBtn.addEventListener('click', vpdlOpenDrawer);
  if (vpdlCloseBtn) vpdlCloseBtn.addEventListener('click', vpdlCloseDrawer);
  if (vpdlBackdrop) vpdlBackdrop.addEventListener('click', vpdlCloseDrawer);

  vpdlMobileLinks.forEach(function(link) {
    link.addEventListener('click', vpdlCloseDrawer);
  });

  if (vpdlDrawer) {
    vpdlDrawer.addEventListener('click', function(e) {
      if (e.target === vpdlDrawer) vpdlCloseDrawer();
    });
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && vpdlDrawer && vpdlDrawer.classList.contains('vpdl-is-open')) {
      vpdlCloseDrawer();
    }
  });

  // =========================================================
  // 3. HOMEPAGE: TESTIMONIAL SLIDER
  // =========================================================
  const vpdlTrack = document.getElementById('vpdlTestimonialTrack');
  const vpdlSlides = vpdlTrack ? vpdlTrack.querySelectorAll('.vpdl-testimonial-slide') : [];
  const vpdlDots = document.querySelectorAll('.vpdl-slider-dot');
  const vpdlPrevBtn = document.getElementById('vpdlPrevSlide');
  const vpdlNextBtn = document.getElementById('vpdlNextSlide');
  let vpdlCurrentIndex = 0;

  function vpdlUpdateSlider(index) {
    if (!vpdlTrack || vpdlSlides.length === 0) return;
    if (index < 0) index = vpdlSlides.length - 1;
    if (index >= vpdlSlides.length) index = 0;
    vpdlCurrentIndex = index;
    vpdlTrack.style.transform = 'translateX(-' + (vpdlCurrentIndex * 100) + '%)';
    vpdlDots.forEach(function(dot, dIdx) {
      dot.classList.toggle('vpdl-is-active', dIdx === vpdlCurrentIndex);
    });
  }

  if (vpdlPrevBtn && vpdlNextBtn) {
    vpdlPrevBtn.addEventListener('click', function() { vpdlUpdateSlider(vpdlCurrentIndex - 1); });
    vpdlNextBtn.addEventListener('click', function() { vpdlUpdateSlider(vpdlCurrentIndex + 1); });
    vpdlDots.forEach(function(dot, i) {
      dot.addEventListener('click', function() {
        const idx = dot.getAttribute('data-index');
        vpdlUpdateSlider(idx !== null ? parseInt(idx, 10) : i);
      });
    });
  }

  // =========================================================
  // 4. HOMEPAGE: FAQ ACCORDION
  // =========================================================
  const vpdlFaqUnits = document.querySelectorAll('.vpdl-faq-unit');
  vpdlFaqUnits.forEach(function(unit) {
    const btn = unit.querySelector('button');
    const content = unit.querySelector('.vpdl-faq-content');
    if (!btn) return;

    btn.addEventListener('click', function() {
      const isOpen = unit.classList.contains('vpdl-is-open');
      vpdlFaqUnits.forEach(function(u) {
        u.classList.remove('vpdl-is-open');
        const uBtn = u.querySelector('button');
        const uContent = u.querySelector('.vpdl-faq-content');
        if (uBtn) uBtn.setAttribute('aria-expanded', 'false');
        if (uContent) uContent.style.maxHeight = null;
      });
      if (!isOpen) {
        unit.classList.add('vpdl-is-open');
        btn.setAttribute('aria-expanded', 'true');
        if (content) content.style.maxHeight = content.scrollHeight + 30 + 'px';
      }
    });
  });

  // =========================================================
  // 5. HOMEPAGE: CONSULTATION INTAKE FORM
  // =========================================================
  const vpdlIntakeForm = document.getElementById('vpdlProjectIntakeForm');
  if (vpdlIntakeForm) {
    vpdlIntakeForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const nameEl = document.getElementById('vpdlClientName');
      const emailEl = document.getElementById('vpdlClientEmail');
      const phoneEl = document.getElementById('vpdlClientPhone');
      const name = nameEl ? nameEl.value.trim() : '';
      const email = emailEl ? emailEl.value.trim() : '';
      const phone = phoneEl ? phoneEl.value.trim() : '';
      const submitBtn = document.getElementById('vpdlHomeConsultationBtn');
      const btnText = document.getElementById('vpdlHomeBtnText');
      const statusBox = document.getElementById('vpdlFormSuccessMessage');

      if (!name || !email || !phone) {
        if (statusBox) {
          statusBox.classList.remove('vpdl-is-hidden');
          statusBox.classList.add('vpdl-is-error');
          statusBox.innerText = 'Please complete all required fields marked with an asterisk (*).';
        }
        return;
      }

      if (submitBtn) submitBtn.disabled = true;
      if (btnText) btnText.innerText = 'Transmitting Brief...';

      setTimeout(function() {
        if (statusBox) {
          statusBox.classList.remove('vpdl-is-hidden', 'vpdl-is-error');
          statusBox.innerText = 'Thank you. Your consultation brief has been recorded. Our practice directors will review your parameters and follow up within 24 business hours.';
        }
        vpdlIntakeForm.reset();
        if (submitBtn) submitBtn.disabled = false;
        if (btnText) btnText.innerText = 'Submit Free Consultation Request';
      }, 1000);
    });
  }

  // =========================================================
  // 6. HOMEPAGE: VIDEO DROPZONE & APPRAISAL FORM
  // =========================================================
  const vpdlDropzone = document.getElementById('vpdlVideoDropzone');
  const vpdlFileInput = document.getElementById('vpdlSiteVideoFile');
  const vpdlDropzoneContent = document.getElementById('vpdlDropzoneContent');
  const vpdlSelectedChip = document.getElementById('vpdlDropzoneSelectedChip');
  const vpdlSelectedFileName = document.getElementById('vpdlSelectedVideoName');
  const vpdlRemoveFileBtn = document.getElementById('vpdlRemoveVideoFileBtn');

  if (vpdlDropzone && vpdlFileInput) {
    vpdlDropzone.addEventListener('click', function(e) {
      if (e.target !== vpdlRemoveFileBtn && (!vpdlSelectedChip || !vpdlSelectedChip.contains(e.target))) {
        vpdlFileInput.click();
      }
    });

    ['dragenter', 'dragover'].forEach(function(eventName) {
      vpdlDropzone.addEventListener(eventName, function(e) {
        e.preventDefault();
        e.stopPropagation();
        vpdlDropzone.classList.add('vpdl-is-dragover');
      });
    });

    ['dragleave', 'drop'].forEach(function(eventName) {
      vpdlDropzone.addEventListener(eventName, function(e) {
        e.preventDefault();
        e.stopPropagation();
        vpdlDropzone.classList.remove('vpdl-is-dragover');
      });
    });

    vpdlDropzone.addEventListener('drop', function(e) {
      if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]) {
        vpdlFileInput.files = e.dataTransfer.files;
        vpdlUpdateFileState(e.dataTransfer.files[0]);
      }
    });

    vpdlFileInput.addEventListener('change', function() {
      if (vpdlFileInput.files && vpdlFileInput.files[0]) {
        vpdlUpdateFileState(vpdlFileInput.files[0]);
      }
    });

    function vpdlUpdateFileState(file) {
      if (!file) return;
      const maxBytes = 100 * 1024 * 1024;
      const vStatus = document.getElementById('vpdlVideoSuccessMessage');
      if (file.size > maxBytes) {
        vpdlFileInput.value = '';
        if (vStatus) {
          vStatus.classList.remove('vpdl-is-hidden');
          vStatus.classList.add('vpdl-is-error');
          vStatus.innerText = 'Selected file exceeds the 100MB limit. Please compress the video or use Option B (cloud link).';
        }
        return;
      }
      const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
      if (vpdlSelectedFileName) vpdlSelectedFileName.innerText = file.name + ' (' + sizeMb + ' MB)';
      if (vpdlDropzoneContent) vpdlDropzoneContent.classList.add('vpdl-is-hidden');
      if (vpdlSelectedChip) vpdlSelectedChip.classList.remove('vpdl-is-hidden');
    }

    if (vpdlRemoveFileBtn) {
      vpdlRemoveFileBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        vpdlFileInput.value = '';
        if (vpdlSelectedChip) vpdlSelectedChip.classList.add('vpdl-is-hidden');
        if (vpdlDropzoneContent) vpdlDropzoneContent.classList.remove('vpdl-is-hidden');
      });
    }
  }

  const vpdlVideoForm = document.getElementById('vpdlVideoAppraisalForm');
  if (vpdlVideoForm) {
    vpdlVideoForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const vNameEl = document.getElementById('vpdlVideoClientName');
      const vEmailEl = document.getElementById('vpdlVideoClientEmail');
      const vPhoneEl = document.getElementById('vpdlVideoClientPhone');
      const vLinkEl = document.getElementById('vpdlVideoCloudLink');
      const vName = vNameEl ? vNameEl.value.trim() : '';
      const vEmail = vEmailEl ? vEmailEl.value.trim() : '';
      const vPhone = vPhoneEl ? vPhoneEl.value.trim() : '';
      const vLink = vLinkEl ? vLinkEl.value.trim() : '';
      const hasFile = vpdlFileInput && vpdlFileInput.files && vpdlFileInput.files.length > 0;
      const vStatus = document.getElementById('vpdlVideoSuccessMessage');
      const vBtn = document.getElementById('vpdlVideoSubmitBtn');
      const vBtnText = document.getElementById('vpdlVideoBtnText');

      if (!vName || !vEmail || !vPhone) {
        if (vStatus) {
          vStatus.classList.remove('vpdl-is-hidden');
          vStatus.classList.add('vpdl-is-error');
          vStatus.innerText = 'Please ensure your name, email, and telephone number are filled in.';
        }
        return;
      }

      if (!hasFile && !vLink) {
        if (vStatus) {
          vStatus.classList.remove('vpdl-is-hidden');
          vStatus.classList.add('vpdl-is-error');
          vStatus.innerText = 'Please attach a video file (Option A) or paste a cloud link (Option B) for our engineers to review.';
        }
        return;
      }

      if (vBtn) vBtn.disabled = true;
      if (vBtnText) vBtnText.innerText = 'Uploading Walkthrough & Parameters...';

      setTimeout(function() {
        if (vStatus) {
          vStatus.classList.remove('vpdl-is-hidden', 'vpdl-is-error');
          vStatus.innerText = 'Thank you, ' + vName + '. Your site walkthrough has been forwarded to our engineering desk. We will review your footage and issue meeting invites via your preferred video platform shortly.';
        }
        vpdlVideoForm.reset();
        if (vpdlFileInput) vpdlFileInput.value = '';
        if (vpdlSelectedChip) vpdlSelectedChip.classList.add('vpdl-is-hidden');
        if (vpdlDropzoneContent) vpdlDropzoneContent.classList.remove('vpdl-is-hidden');
        if (vBtn) vBtn.disabled = false;
        if (vBtnText) vBtnText.innerText = 'Submit Walkthrough & Book Video Meeting';
      }, 1200);
    });
  }

  // =========================================================
  // 7. SERVICES PAGE VERTICAL TAB & HASH SYNC ENGINE
  // =========================================================
  const vpdlVtabBtns = document.querySelectorAll('.vpdl-vtab-btn');
  const vpdlTabPanels = document.querySelectorAll('.vpdl-tab-panel');

  if (vpdlVtabBtns.length > 0 && vpdlTabPanels.length > 0) {
    function vpdlActivateServiceTab(tabKey) {
      if (!tabKey) return;

      const targetBtn = document.querySelector('.vpdl-vtab-btn[data-tab="' + tabKey + '"]');
      const targetPanel = document.getElementById('vpdlPanel-' + tabKey);

      if (targetBtn && targetPanel) {
        vpdlVtabBtns.forEach(function(b) {
          b.classList.remove('vpdl-is-active');
          b.setAttribute('aria-selected', 'false');
        });
        vpdlTabPanels.forEach(function(p) {
          p.classList.remove('vpdl-is-active');
        });

        targetBtn.classList.add('vpdl-is-active');
        targetBtn.setAttribute('aria-selected', 'true');
        targetPanel.classList.add('vpdl-is-active');

        if (window.innerWidth <= 900) {
          targetPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      }
    }

    vpdlVtabBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        const tabKey = this.getAttribute('data-tab');
        vpdlActivateServiceTab(tabKey);
        if (history.replaceState) {
          history.replaceState(null, null, '#' + tabKey);
        }
      });
    });

    const initialHash = window.location.hash.replace('#', '');
    if (initialHash) {
      vpdlActivateServiceTab(initialHash);
    }
  }

  // =========================================================
  // 8. STAGGERED SCROLL REVEAL OBSERVER (GLOBAL & ABOUT PAGE)
  // =========================================================
  const vpdlRevealTargets = document.querySelectorAll('[data-reveal]');

  if (vpdlRevealTargets.length > 0) {
    if ('IntersectionObserver' in window) {
      const revealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            const target = entry.target;

            const children = target.querySelectorAll('.vpdl-phil-card, .vpdl-leader-card, .vpdl-timeline-item');
            if (children.length > 0) {
              children.forEach(function(child, index) {
                child.style.transitionDelay = (index * 0.075) + 's';
              });
            }

            target.classList.add('vpdl-is-visible');
            revealObserver.unobserve(target);
          }
        });
      }, {
        threshold: 0.08,
        rootMargin: '0px 0px -50px 0px'
      });

      vpdlRevealTargets.forEach(function(el) {
        revealObserver.observe(el);
      });
    } else {
      vpdlRevealTargets.forEach(function(el) {
        el.classList.add('vpdl-is-visible');
      });
    }
  }

  // =========================================================
  // 9. IN-PAGE SCROLLSPY FOR GUIDELINES SUBNAV (RESOURCES PAGE)
  // =========================================================
  const vpdlGuidelineSections = document.querySelectorAll('.vpdl-guideline-block');
  const vpdlSubnavChips = document.querySelectorAll('.vpdl-subnav-chip');

  if (vpdlGuidelineSections.length > 0 && vpdlSubnavChips.length > 0) {
    window.addEventListener('scroll', function() {
      let currentSection = '';
      const scrollPos = window.pageYOffset + 140;

      vpdlGuidelineSections.forEach(function(sec) {
        const top = sec.offsetTop;
        const height = sec.offsetHeight;
        if (scrollPos >= top && scrollPos < top + height) {
          currentSection = sec.getAttribute('id');
        }
      });

      vpdlSubnavChips.forEach(function(chip) {
        chip.classList.remove('vpdl-active');
        if (chip.getAttribute('href') === '#' + currentSection) {
          chip.classList.add('vpdl-active');
        }
      });
    }, { passive: true });
  }

  // =========================================================
  // 10. SINGLE CAREER APPLICATION MODAL CONTROLLER
  // =========================================================
  const vpdlCareerModal = document.getElementById('vpdlApplyModal');
  const vpdlOpenCareerModalBtns = document.querySelectorAll('.vpdl-open-apply-modal-btn');
  const vpdlCloseCareerModalBtn = document.getElementById('vpdlCloseApplyModal');
  const vpdlCareerApplyForm = document.getElementById('vpdlSingleCareerApplyForm');
  const vpdlCareerAlertBox = document.getElementById('vpdlModalSuccessAlert');
  const vpdlCareerSubmitBtn = document.getElementById('vpdlBtnSubmitModal');
  const vpdlCareerSubmitText = document.getElementById('vpdlBtnModalText');

  if (vpdlCareerModal) {
    vpdlOpenCareerModalBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        vpdlCareerModal.classList.add('vpdl-is-open');
        vpdlCareerModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        const nameInput = document.getElementById('vpdlAppName');
        if (nameInput) setTimeout(function() { nameInput.focus(); }, 200);
      });
    });

    function vpdlCloseCareerModal() {
      vpdlCareerModal.classList.remove('vpdl-is-open');
      vpdlCareerModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    if (vpdlCloseCareerModalBtn) vpdlCloseCareerModalBtn.addEventListener('click', vpdlCloseCareerModal);

    vpdlCareerModal.addEventListener('click', function(e) {
      if (e.target === vpdlCareerModal) vpdlCloseCareerModal();
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && vpdlCareerModal.classList.contains('vpdl-is-open')) {
        vpdlCloseCareerModal();
      }
    });

    if (vpdlCareerApplyForm) {
      vpdlCareerApplyForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const nameEl = document.getElementById('vpdlAppName');
        const emailEl = document.getElementById('vpdlAppEmail');
        const phoneEl = document.getElementById('vpdlAppPhone');
        const name = nameEl ? nameEl.value.trim() : '';
        const email = emailEl ? emailEl.value.trim() : '';
        const phone = phoneEl ? phoneEl.value.trim() : '';

        if (!name || !email || !phone) {
          if (vpdlCareerAlertBox) {
            vpdlCareerAlertBox.classList.remove('vpdl-is-hidden');
            vpdlCareerAlertBox.classList.add('vpdl-is-error');
            vpdlCareerAlertBox.innerText = 'Please ensure your full name, email, and contact number are provided.';
          }
          return;
        }

        if (vpdlCareerSubmitBtn) vpdlCareerSubmitBtn.disabled = true;
        if (vpdlCareerSubmitText) vpdlCareerSubmitText.innerText = 'Transmitting Candidate File...';

        setTimeout(function() {
          if (vpdlCareerAlertBox) {
            vpdlCareerAlertBox.classList.remove('vpdl-is-hidden', 'vpdl-is-error');
            vpdlCareerAlertBox.innerText = 'Thank you, ' + name + '. Your candidate dossier has been forwarded directly to our practice directors. We will contact you following technical review.';
          }
          vpdlCareerApplyForm.reset();
          if (vpdlCareerSubmitBtn) vpdlCareerSubmitBtn.disabled = false;
          if (vpdlCareerSubmitText) vpdlCareerSubmitText.innerText = 'Submit Application to Practice Directors';
          setTimeout(vpdlCloseCareerModal, 3500);
        }, 1000);
      });
    }
  }

  // =========================================================
  // 11. REAL-TIME 60-SECOND TARIFF ENGINE (QUOTE CALCULATOR)
  // =========================================================
  const vpdlCalcWrapper = document.querySelector('.vpdl-calculator-page-wrapper');

  if (vpdlCalcWrapper) {
    const areaSlider      = document.getElementById('vpdlFloorAreaRange');
    const areaDisplay     = document.getElementById('vpdlAreaDisplay');
    const sliderFillTrack = document.getElementById('vpdlSliderFillTrack');
    const typologies      = document.querySelectorAll('input[name="vpdl_calc_typology"]');

    const chkPlanning     = document.getElementById('vpdlChkPlanning');
    const chkArchitecture = document.getElementById('vpdlChkArchitecture');
    const chkStructural   = document.getElementById('vpdlChkStructural');
    const chkSurveys      = document.getElementById('vpdlChkSurveys');
    const chkManagement   = document.getElementById('vpdlChkManagement');

    const boxPlanning     = document.getElementById('vpdlBoxPlanning');
    const boxArchitecture = document.getElementById('vpdlBoxArchitecture');
    const boxStructural   = document.getElementById('vpdlBoxStructural');
    const boxSurveys      = document.getElementById('vpdlBoxSurveys');
    const boxManagement   = document.getElementById('vpdlBoxManagement');

    const feePlanningEl   = document.getElementById('vpdlFeePlanning');
    const feeArchEl       = document.getElementById('vpdlFeeArchitecture');
    const feeStructEl     = document.getElementById('vpdlFeeStructural');
    const feeSurveysEl    = document.getElementById('vpdlFeeSurveys');
    const feeMgmtEl       = document.getElementById('vpdlFeeManagement');

    const summaryList        = document.getElementById('vpdlSummaryList');
    const displaySubtotal    = document.getElementById('vpdlDisplaySubtotal');
    const displayVat         = document.getElementById('vpdlDisplayVat');
    const displayTotal       = document.getElementById('vpdlDisplayGrandTotal');
    const displaySchemeTitle = document.getElementById('vpdlDisplaySchemeTitle');
    const displaySchemeArea  = document.getElementById('vpdlDisplaySchemeArea');

    const postScope      = document.getElementById('vpdlPostScope');
    const postSqm        = document.getElementById('vpdlPostSqm');
    const postServices   = document.getElementById('vpdlPostServices');
    const postSubtotal   = document.getElementById('vpdlPostSubtotal');
    const postVat        = document.getElementById('vpdlPostVat');
    const postGrandTotal = document.getElementById('vpdlPostGrandTotal');

    const presetParam = (vpdlCalcWrapper.getAttribute('data-preset-service') || '').toLowerCase();

    const tariffs = {
      extension: {
        name: 'Rear / Side Extension',
        planning: 850,
        architecture: 925,
        structural: 975,
        surveys: 725,
        management: 2475
      },
      loft: {
        name: 'Loft / Mansard Conversion',
        planning: 950,
        architecture: 1050,
        structural: 1225,
        surveys: 725,
        management: 2475
      },
      newbuild: {
        name: 'New Build Housing',
        planning: 1975,
        architecture: 2150,
        structural: 1650,
        surveys: 1075,
        management: 3225
      },
      conversion: {
        name: 'Commercial Class MA / HMO Conversion',
        planning: 1950,
        architecture: 1850,
        structural: 1600,
        surveys: 1075,
        management: 3225
      }
    };

    function updateSliderTrack(val) {
      if (!sliderFillTrack || !areaSlider) return;
      const min = parseInt(areaSlider.min, 10);
      const max = parseInt(areaSlider.max, 10);
      const percent = ((val - min) / (max - min)) * 100;
      sliderFillTrack.style.background = 'linear-gradient(to right, #E11D2A 0%, #E11D2A ' + percent + '%, #e2e8f0 ' + percent + '%, #e2e8f0 100%)';
    }

    function recalculateFees() {
      let selectedTyp = 'extension';
      typologies.forEach(function(t) {
        if (t.checked) selectedTyp = t.value;
      });

      const area = areaSlider ? parseInt(areaSlider.value, 10) : 45;
      if (areaDisplay) areaDisplay.innerText = area;
      updateSliderTrack(area);

      const scaleMultiplier = area > 45 ? 1 + ((area - 45) / 190) : 1.0;
      const t = tariffs[selectedTyp];

      const feePlanning     = Math.round((t.planning * scaleMultiplier) / 25) * 25;
      const feeArchitecture = Math.round((t.architecture * scaleMultiplier) / 25) * 25;
      const feeStructural   = Math.round((t.structural * scaleMultiplier) / 25) * 25;
      const feeSurveys      = t.surveys;
      const feeManagement   = Math.round((t.management * scaleMultiplier) / 25) * 25;

      if (feePlanningEl) feePlanningEl.innerText = '£' + feePlanning.toFixed(2);
      if (feeArchEl)     feeArchEl.innerText     = '£' + feeArchitecture.toFixed(2);
      if (feeStructEl)   feeStructEl.innerText   = '£' + feeStructural.toFixed(2);
      if (feeSurveysEl)  feeSurveysEl.innerText  = '£' + feeSurveys.toFixed(2);
      if (feeMgmtEl)     feeMgmtEl.innerText     = '£' + feeManagement.toFixed(2);

      if (boxPlanning && chkPlanning)         boxPlanning.classList.toggle('vpdl-is-selected', chkPlanning.checked);
      if (boxArchitecture && chkArchitecture) boxArchitecture.classList.toggle('vpdl-is-selected', chkArchitecture.checked);
      if (boxStructural && chkStructural)     boxStructural.classList.toggle('vpdl-is-selected', chkStructural.checked);
      if (boxSurveys && chkSurveys)           boxSurveys.classList.toggle('vpdl-is-selected', chkSurveys.checked);
      if (boxManagement && chkManagement)     boxManagement.classList.toggle('vpdl-is-selected', chkManagement.checked);

      let subtotal = 0;
      let summaryHtml = '';
      const activeServices = [];

      if (chkPlanning && chkPlanning.checked) {
        subtotal += feePlanning;
        activeServices.push('Town Planning');
        summaryHtml += '<div class="vpdl-summary-item"><span>Town Planning &amp; Prior Approval</span><strong>£' + feePlanning.toFixed(2) + '</strong></div>';
      }
      if (chkArchitecture && chkArchitecture.checked) {
        subtotal += feeArchitecture;
        activeServices.push('Architecture');
        summaryHtml += '<div class="vpdl-summary-item"><span>Architectural Design &amp; 3D Modeling</span><strong>£' + feeArchitecture.toFixed(2) + '</strong></div>';
      }
      if (chkStructural && chkStructural.checked) {
        subtotal += feeStructural;
        activeServices.push('Structural Calculations');
        summaryHtml += '<div class="vpdl-summary-item"><span>Structural Calculations &amp; Design</span><strong>£' + feeStructural.toFixed(2) + '</strong></div>';
      }
      if (chkSurveys && chkSurveys.checked) {
        subtotal += feeSurveys;
        activeServices.push('Party Wall & Surveys');
        summaryHtml += '<div class="vpdl-summary-item"><span>Party Wall &amp; Building Surveys</span><strong>£' + feeSurveys.toFixed(2) + '</strong></div>';
      }
      if (chkManagement && chkManagement.checked) {
        subtotal += feeManagement;
        activeServices.push('Project Management');
        summaryHtml += '<div class="vpdl-summary-item"><span>Project &amp; Site Management</span><strong>£' + feeManagement.toFixed(2) + '</strong></div>';
      }

      if (activeServices.length === 0) {
        summaryHtml = '<div class="vpdl-summary-item vpdl-summary-item-empty"><em>Please select at least one discipline above.</em></div>';
      }

      if (summaryList) summaryList.innerHTML = summaryHtml;

      const vat = subtotal * 0.20;
      const grandTotal = subtotal + vat;

      const strSubtotal = '£' + subtotal.toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      const strVat      = '£' + vat.toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      const strTotal    = '£' + grandTotal.toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

      if (displaySubtotal)    displaySubtotal.innerText    = strSubtotal;
      if (displayVat)         displayVat.innerText         = strVat;
      if (displayTotal)       displayTotal.innerText       = strTotal;
      if (displaySchemeTitle) displaySchemeTitle.innerText = t.name;
      if (displaySchemeArea)  displaySchemeArea.innerText  = area + ' m²';

      if (postScope)      postScope.value      = t.name;
      if (postSqm)        postSqm.value        = area;
      if (postServices)   postServices.value   = activeServices.join(', ');
      if (postSubtotal)   postSubtotal.value   = strSubtotal;
      if (postVat)        postVat.value        = strVat;
      if (postGrandTotal) postGrandTotal.value = strTotal;
    }

    if (presetParam) {
      if (presetParam.indexOf('struct') !== -1) {
        if (chkPlanning) chkPlanning.checked = false;
        if (chkArchitecture) chkArchitecture.checked = false;
        if (chkStructural) chkStructural.checked = true;
      } else if (presetParam.indexOf('plan') !== -1) {
        if (chkPlanning) chkPlanning.checked = true;
        if (chkArchitecture) chkArchitecture.checked = false;
        if (chkStructural) chkStructural.checked = false;
      } else if (presetParam.indexOf('arch') !== -1) {
        if (chkPlanning) chkPlanning.checked = false;
        if (chkArchitecture) chkArchitecture.checked = true;
        if (chkStructural) chkStructural.checked = false;
      } else if (presetParam.indexOf('party') !== -1 || presetParam.indexOf('survey') !== -1) {
        if (chkPlanning) chkPlanning.checked = false;
        if (chkArchitecture) chkArchitecture.checked = false;
        if (chkStructural) chkStructural.checked = false;
        if (chkSurveys) chkSurveys.checked = true;
      }
    }

    [boxPlanning, boxArchitecture, boxStructural, boxSurveys, boxManagement].forEach(function(box) {
      if (!box) return;
      box.addEventListener('click', function(e) {
        if (e.target.tagName.toLowerCase() === 'input') return;
        const chkId = box.getAttribute('data-chk');
        const chk = document.getElementById(chkId);
        if (chk) {
          chk.checked = !chk.checked;
          recalculateFees();
        }
      });
    });

    if (areaSlider) areaSlider.addEventListener('input', recalculateFees);
    typologies.forEach(function(t) { t.addEventListener('change', recalculateFees); });
    [chkPlanning, chkArchitecture, chkStructural, chkSurveys, chkManagement].forEach(function(chk) {
      if (chk) chk.addEventListener('change', recalculateFees);
    });

    const leadForm = document.getElementById('vpdlCalculatorDirectForm');
    if (leadForm) {
      leadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const nameEl  = document.getElementById('vpdlLeadName');
        const emailEl = document.getElementById('vpdlLeadEmail');
        const phoneEl = document.getElementById('vpdlLeadPhone');
        const name    = nameEl ? nameEl.value.trim() : '';
        const email   = emailEl ? emailEl.value.trim() : '';
        const phone   = phoneEl ? phoneEl.value.trim() : '';
        const btn     = document.getElementById('vpdlBtnSubmitEstimateLead');
        const btnText = document.getElementById('vpdlBtnSubmitLeadText');
        const status  = document.getElementById('vpdlCalcStatusMessage');

        if (!name || !email || !phone) {
          if (status) {
            status.classList.remove('vpdl-is-hidden');
            status.classList.add('vpdl-is-error');
            status.innerText = 'Please complete all required fields marked with an asterisk (*).';
          }
          return;
        }

        if (btn) btn.disabled = true;
        if (btnText) btnText.innerText = 'Locking Estimate & Transmitting...';

        setTimeout(function() {
          if (status) {
            status.classList.remove('vpdl-is-hidden', 'vpdl-is-error');
            const totalVal = postGrandTotal ? postGrandTotal.value : '';
            status.innerText = 'Thank you, ' + name + '. Your calculated configuration (' + totalVal + ') has been registered. Our directors will review your scope and provide preliminary feasibility feedback within 24 business hours.';
          }
          leadForm.reset();
          if (btn) btn.disabled = false;
          if (btnText) btnText.innerText = 'Lock Estimate & Book Free Consultation';
          recalculateFees();
        }, 1100);
      });
    }

    recalculateFees();
  }

  // =========================================================
  // 12. PROJECTS FILTER, REGIONAL MAP SWITCHER & LIGHTBOX
  // =========================================================
  const vpdlProjectFilterBtns = document.querySelectorAll('.vpdl-filter-btn');
  const vpdlProjectCards      = document.querySelectorAll('.vpdl-project-card');

  if (vpdlProjectFilterBtns.length > 0 && vpdlProjectCards.length > 0) {
    vpdlProjectFilterBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        vpdlProjectFilterBtns.forEach(function(b) {
          b.classList.remove('vpdl-active');
          b.setAttribute('aria-pressed', 'false');
        });
        this.classList.add('vpdl-active');
        this.setAttribute('aria-pressed', 'true');

        const filter = this.getAttribute('data-filter');

        vpdlProjectCards.forEach(function(card) {
          if (filter === 'all' || card.getAttribute('data-category') === filter) {
            card.classList.remove('vpdl-is-hidden-card');
          } else {
            card.classList.add('vpdl-is-hidden-card');
          }
        });
      });
    });
  }

  // Regional Project Management Google Map Switcher
  const vpdlHubItems  = document.querySelectorAll('.vpdl-hub-item');
  const vpdlMapIframe = document.getElementById('vpdlRegionalMapIframe');

  if (vpdlHubItems.length > 0 && vpdlMapIframe) {
    const hubLocations = {
      newport: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.4734005888!2d-3.0805569!3d51.5877429!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4871e44fefb4d7f5%3A0x6b9d62d2948bc8c4!2sNewport%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000000!5m2!1sen!2suk',
      bristol: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d80016.92989269785!2d-2.6841289!3d51.4684534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4871836681b3d861%3A0x8ee4b22e4b9ad71f!2sBristol%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000001!5m2!1sen!2suk',
      london:  'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.4734005888!2d-0.4500000!3d51.5000000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4876722026197171%3A0xb35a3962635905d!2sHayes%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000002!5m2!1sen!2suk',
      north:   'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d151248.8893708307!2d-1.617439!3d53.800755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48795c1e49c5e317%3A0x89292a83e07f9c9!2sLeeds%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000003!5m2!1sen!2suk'
    };

    vpdlHubItems.forEach(function(item) {
      item.addEventListener('click', function() {
        vpdlHubItems.forEach(function(h) { h.classList.remove('vpdl-is-active'); });
        this.classList.add('vpdl-is-active');

        const hub = this.getAttribute('data-hub');
        if (hubLocations[hub]) {
          vpdlMapIframe.src = hubLocations[hub];
        }
      });
    });
  }

  // Fullscreen Lightbox Controls
  const vpdlGalleryItems     = document.querySelectorAll('.vpdl-gallery-item');
  const vpdlLightboxModal    = document.getElementById('vpdlGalleryLightbox');
  const vpdlLightboxImage    = document.getElementById('vpdlLightboxImage');
  const vpdlLightboxTitle    = document.getElementById('vpdlLightboxTitle');
  const vpdlLightboxDesc     = document.getElementById('vpdlLightboxDesc');
  const vpdlCloseLightboxBtn = document.getElementById('vpdlCloseGalleryLightboxBtn');

  if (vpdlLightboxModal && vpdlGalleryItems.length > 0) {
    function vpdlCloseGalleryLightbox() {
      vpdlLightboxModal.classList.remove('vpdl-is-open');
      document.body.style.overflow = '';
    }

    vpdlGalleryItems.forEach(function(item) {
      item.addEventListener('click', function() {
        const src   = this.getAttribute('data-lightbox-src');
        const title = this.getAttribute('data-lightbox-title');
        const desc  = this.getAttribute('data-lightbox-desc');

        if (src && vpdlLightboxImage && vpdlLightboxTitle && vpdlLightboxDesc) {
          vpdlLightboxImage.src       = src;
          vpdlLightboxTitle.innerText = title || '';
          vpdlLightboxDesc.innerText  = desc || '';
          vpdlLightboxModal.classList.add('vpdl-is-open');
          document.body.style.overflow = 'hidden';
        }
      });
    });

    if (vpdlCloseLightboxBtn) {
      vpdlCloseLightboxBtn.addEventListener('click', vpdlCloseGalleryLightbox);
    }

    vpdlLightboxModal.addEventListener('click', function(e) {
      if (e.target === vpdlLightboxModal) {
        vpdlCloseGalleryLightbox();
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && vpdlLightboxModal.classList.contains('vpdl-is-open')) {
        vpdlCloseGalleryLightbox();
      }
    });
  }
});