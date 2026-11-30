document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  // =========================================================
  // 1. HEADER ELEVATION & SCROLL OFFSET
  // =========================================================
  const masterHeader = document.getElementById('siteHeaderMaster');
  const scrollThreshold = 38;

  function onScroll() {
    if (!masterHeader) return;
    if (window.pageYOffset > scrollThreshold) {
      masterHeader.classList.add('is-scrolled');
    } else {
      masterHeader.classList.remove('is-scrolled');
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // =========================================================
  // 2. MOBILE DRAWER CONTROLS
  // =========================================================
  const openBtn = document.getElementById('mobileMenuOpen');
  const closeBtn = document.getElementById('mobileMenuClose');
  const drawer = document.getElementById('mobileDrawer');
  const backdrop = document.getElementById('mobileDrawerBackdrop');
  const mobileLinks = document.querySelectorAll('.mobile-link');

  function openDrawer() {
    if (!drawer) return;
    drawer.classList.add('is-open');
    if (backdrop) backdrop.classList.add('active');
    if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
  }

  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove('is-open');
    if (backdrop) backdrop.classList.remove('active');
    if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }

  if (openBtn) openBtn.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (backdrop) backdrop.addEventListener('click', closeDrawer);

  mobileLinks.forEach(function(link) {
    link.addEventListener('click', closeDrawer);
  });

  if (drawer) {
    drawer.addEventListener('click', function(e) {
      if (e.target === drawer) closeDrawer();
    });
  }

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && drawer && drawer.classList.contains('is-open')) {
      closeDrawer();
    }
  });

  // =========================================================
  // 3. HOMEPAGE: TESTIMONIAL SLIDER
  // =========================================================
  const track = document.getElementById('testimonialTrack');
  const slides = track ? track.querySelectorAll('.testimonial-slide') : [];
  const dots = document.querySelectorAll('.slider-dot');
  const prevBtn = document.getElementById('prevSlide');
  const nextBtn = document.getElementById('nextSlide');
  let currentIndex = 0;

  function updateSlider(index) {
    if (!track || slides.length === 0) return;
    if (index < 0) index = slides.length - 1;
    if (index >= slides.length) index = 0;
    currentIndex = index;
    track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';
    dots.forEach(function(dot, dIdx) {
      dot.classList.toggle('is-active', dIdx === currentIndex);
    });
  }

  if (prevBtn && nextBtn) {
    prevBtn.addEventListener('click', function() { updateSlider(currentIndex - 1); });
    nextBtn.addEventListener('click', function() { updateSlider(currentIndex + 1); });
    dots.forEach(function(dot, i) {
      dot.addEventListener('click', function() {
        const idx = dot.getAttribute('data-index');
        updateSlider(idx !== null ? parseInt(idx, 10) : i);
      });
    });
  }

  // =========================================================
  // 4. HOMEPAGE: FAQ ACCORDION
  // =========================================================
  const faqUnits = document.querySelectorAll('.faq-unit');
  faqUnits.forEach(function(unit) {
    const btn = unit.querySelector('button');
    const content = unit.querySelector('.faq-content');
    if (!btn) return;

    btn.addEventListener('click', function() {
      const isOpen = unit.classList.contains('is-open');
      faqUnits.forEach(function(u) {
        u.classList.remove('is-open');
        const uBtn = u.querySelector('button');
        const uContent = u.querySelector('.faq-content');
        if (uBtn) uBtn.setAttribute('aria-expanded', 'false');
        if (uContent) uContent.style.maxHeight = null;
      });
      if (!isOpen) {
        unit.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        if (content) content.style.maxHeight = content.scrollHeight + 30 + 'px';
      }
    });
  });

  // =========================================================
  // 5. HOMEPAGE: CONSULTATION INTAKE FORM
  // =========================================================
  const intakeForm = document.getElementById('projectIntakeForm');
  if (intakeForm) {
    intakeForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const name = document.getElementById('clientName').value.trim();
      const email = document.getElementById('clientEmail').value.trim();
      const phone = document.getElementById('clientPhone').value.trim();
      const submitBtn = document.getElementById('homeConsultationBtn');
      const btnText = document.getElementById('homeBtnText');
      const statusBox = document.getElementById('formSuccessMessage');

      if (!name || !email || !phone) {
        statusBox.classList.remove('is-hidden');
        statusBox.classList.add('is-error');
        statusBox.innerText = 'Please complete all required fields marked with an asterisk (*).';
        return;
      }

      if (submitBtn) submitBtn.disabled = true;
      if (btnText) btnText.innerText = 'Transmitting Brief...';

      setTimeout(function() {
        statusBox.classList.remove('is-hidden', 'is-error');
        statusBox.innerText = 'Thank you. Your consultation brief has been recorded. Our practice directors will review your parameters and follow up within 24 business hours.';
        intakeForm.reset();
        if (submitBtn) submitBtn.disabled = false;
        if (btnText) btnText.innerText = 'Submit Free Consultation Request';
      }, 1000);
    });
  }

  // =========================================================
  // 6. HOMEPAGE: VIDEO DROPZONE & APPRAISAL FORM
  // =========================================================
  const dropzone = document.getElementById('videoDropzone');
  const fileInput = document.getElementById('siteVideoFile');
  const dropzoneContent = document.getElementById('dropzoneContent');
  const selectedChip = document.getElementById('dropzoneSelectedChip');
  const selectedFileName = document.getElementById('selectedVideoName');
  const removeFileBtn = document.getElementById('removeVideoFileBtn');

  if (dropzone && fileInput) {
    dropzone.addEventListener('click', function(e) {
      if (e.target !== removeFileBtn && (!selectedChip || !selectedChip.contains(e.target))) {
        fileInput.click();
      }
    });

    ['dragenter', 'dragover'].forEach(function(eventName) {
      dropzone.addEventListener(eventName, function(e) {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.add('is-dragover');
      });
    });

    ['dragleave', 'drop'].forEach(function(eventName) {
      dropzone.addEventListener(eventName, function(e) {
        e.preventDefault();
        e.stopPropagation();
        dropzone.classList.remove('is-dragover');
      });
    });

    dropzone.addEventListener('drop', function(e) {
      if (e.dataTransfer.files && e.dataTransfer.files[0]) {
        fileInput.files = e.dataTransfer.files;
        updateFileState(e.dataTransfer.files[0]);
      }
    });

    fileInput.addEventListener('change', function() {
      if (fileInput.files && fileInput.files[0]) {
        updateFileState(fileInput.files[0]);
      }
    });

    function updateFileState(file) {
      if (!file) return;
      const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
      if (selectedFileName) selectedFileName.innerText = file.name + ' (' + sizeMb + ' MB)';
      if (dropzoneContent) dropzoneContent.classList.add('is-hidden');
      if (selectedChip) selectedChip.classList.remove('is-hidden');
    }

    if (removeFileBtn) {
      removeFileBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        fileInput.value = '';
        if (selectedChip) selectedChip.classList.add('is-hidden');
        if (dropzoneContent) dropzoneContent.classList.remove('is-hidden');
      });
    }
  }

  const videoForm = document.getElementById('videoAppraisalForm');
  if (videoForm) {
    videoForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const vName = document.getElementById('videoClientName').value.trim();
      const vEmail = document.getElementById('videoClientEmail').value.trim();
      const vPhone = document.getElementById('videoClientPhone').value.trim();
      const vLink = document.getElementById('videoCloudLink').value.trim();
      const hasFile = fileInput && fileInput.files && fileInput.files.length > 0;
      const vStatus = document.getElementById('videoSuccessMessage');
      const vBtn = document.getElementById('videoSubmitBtn');
      const vBtnText = document.getElementById('videoBtnText');

      if (!vName || !vEmail || !vPhone) {
        vStatus.classList.remove('is-hidden');
        vStatus.classList.add('is-error');
        vStatus.innerText = 'Please ensure your name, email, and telephone number are filled in.';
        return;
      }

      if (!hasFile && !vLink) {
        vStatus.classList.remove('is-hidden');
        vStatus.classList.add('is-error');
        vStatus.innerText = 'Please attach a video file (Option A) or paste a cloud link (Option B) for our engineers to review.';
        return;
      }

      if (vBtn) vBtn.disabled = true;
      if (vBtnText) vBtnText.innerText = 'Uploading Walkthrough & Parameters...';

      setTimeout(function() {
        vStatus.classList.remove('is-hidden', 'is-error');
        vStatus.innerText = 'Thank you, ' + vName + '. Your site walkthrough has been forwarded to our engineering desk. We will review your footage and issue meeting invites via your preferred video platform shortly.';
        videoForm.reset();
        if (fileInput) fileInput.value = '';
        if (selectedChip) selectedChip.classList.add('is-hidden');
        if (dropzoneContent) dropzoneContent.classList.remove('is-hidden');
        if (vBtn) vBtn.disabled = false;
        if (vBtnText) vBtnText.innerText = 'Submit Walkthrough & Book Video Meeting';
      }, 1200);
    });
  }

  // =========================================================
  // 7. SERVICES PAGE VERTICAL TAB & HASH SYNC ENGINE
  // =========================================================
  const vtabBtns = document.querySelectorAll('.vtab-btn');
  const tabPanels = document.querySelectorAll('.tab-panel');

  if (vtabBtns.length > 0 && tabPanels.length > 0) {
    function activateServiceTab(tabKey) {
      if (!tabKey) return;

      const targetBtn = document.querySelector('.vtab-btn[data-tab="' + tabKey + '"]');
      const targetPanel = document.getElementById('panel-' + tabKey);

      if (targetBtn && targetPanel) {
        vtabBtns.forEach(function(b) {
          b.classList.remove('is-active');
          b.setAttribute('aria-selected', 'false');
        });
        tabPanels.forEach(function(p) {
          p.classList.remove('is-active');
        });

        targetBtn.classList.add('is-active');
        targetBtn.setAttribute('aria-selected', 'true');
        targetPanel.classList.add('is-active');

        if (window.innerWidth <= 900) {
          targetPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
      }
    }

    vtabBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        const tabKey = this.getAttribute('data-tab');
        activateServiceTab(tabKey);
        if (history.replaceState) {
          history.replaceState(null, null, '#' + tabKey);
        }
      });
    });

    const initialHash = window.location.hash.replace('#', '');
    if (initialHash) {
      activateServiceTab(initialHash);
    }
  }

  // =========================================================
  // 8. STAGGERED SCROLL REVEAL OBSERVER (GLOBAL & ABOUT PAGE)
  // =========================================================
  const revealTargets = document.querySelectorAll('[data-reveal]');

  if (revealTargets.length > 0) {
    if ('IntersectionObserver' in window) {
      const revealObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            const target = entry.target;

            const children = target.querySelectorAll('.phil-card, .leader-card, .timeline-item');
            if (children.length > 0) {
              children.forEach(function(child, index) {
                child.style.transitionDelay = (index * 0.075) + 's';
              });
            }

            target.classList.add('is-visible');
            revealObserver.unobserve(target);
          }
        });
      }, {
        threshold: 0.08,
        rootMargin: '0px 0px -50px 0px'
      });

      revealTargets.forEach(function(el) {
        revealObserver.observe(el);
      });
    } else {
      revealTargets.forEach(function(el) {
        el.classList.add('is-visible');
      });
    }
  }

  // =========================================================
  // 9. IN-PAGE SCROLLSPY FOR GUIDELINES SUBNAV (RESOURCES PAGE)
  // =========================================================
  const guidelineSections = document.querySelectorAll('.guideline-block');
  const subnavChips = document.querySelectorAll('.subnav-chip');

  if (guidelineSections.length > 0 && subnavChips.length > 0) {
    window.addEventListener('scroll', function() {
      let currentSection = '';
      const scrollPos = window.pageYOffset + 140;

      guidelineSections.forEach(function(sec) {
        const top = sec.offsetTop;
        const height = sec.offsetHeight;
        if (scrollPos >= top && scrollPos < top + height) {
          currentSection = sec.getAttribute('id');
        }
      });

      subnavChips.forEach(function(chip) {
        chip.classList.remove('active');
        if (chip.getAttribute('href') === '#' + currentSection) {
          chip.classList.add('active');
        }
      });
    }, { passive: true });
  }

  // =========================================================
  // 10. SINGLE CAREER APPLICATION MODAL CONTROLLER
  // =========================================================
  const careerModal = document.getElementById('applyModal');
  const openCareerModalBtns = document.querySelectorAll('.open-apply-modal-btn');
  const closeCareerModalBtn = document.getElementById('closeApplyModal');
  const careerApplyForm = document.getElementById('singleCareerApplyForm');
  const careerAlertBox = document.getElementById('modalSuccessAlert');
  const careerSubmitBtn = document.getElementById('btnSubmitModal');
  const careerSubmitText = document.getElementById('btnModalText');

  if (careerModal) {
    openCareerModalBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        careerModal.classList.add('is-open');
        careerModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        const nameInput = document.getElementById('appName');
        if (nameInput) setTimeout(function() { nameInput.focus(); }, 200);
      });
    });

    function closeCareerModal() {
      careerModal.classList.remove('is-open');
      careerModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
    }

    if (closeCareerModalBtn) closeCareerModalBtn.addEventListener('click', closeCareerModal);

    careerModal.addEventListener('click', function(e) {
      if (e.target === careerModal) closeCareerModal();
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && careerModal.classList.contains('is-open')) {
        closeCareerModal();
      }
    });

    if (careerApplyForm) {
      careerApplyForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const name = document.getElementById('appName').value.trim();
        const email = document.getElementById('appEmail').value.trim();
        const phone = document.getElementById('appPhone').value.trim();

        if (!name || !email || !phone) {
          careerAlertBox.classList.remove('is-hidden');
          careerAlertBox.classList.add('is-error');
          careerAlertBox.innerText = 'Please ensure your full name, email, and contact number are provided.';
          return;
        }

        if (careerSubmitBtn) careerSubmitBtn.disabled = true;
        if (careerSubmitText) careerSubmitText.innerText = 'Transmitting Candidate File...';

        setTimeout(function() {
          careerAlertBox.classList.remove('is-hidden', 'is-error');
          careerAlertBox.innerText = 'Thank you, ' + name + '. Your candidate dossier has been forwarded directly to our practice directors. We will contact you following technical review.';
          careerApplyForm.reset();
          if (careerSubmitBtn) careerSubmitBtn.disabled = false;
          if (careerSubmitText) careerSubmitText.innerText = 'Submit Application to Practice Directors';
          setTimeout(closeCareerModal, 3500);
        }, 1000);
      });
    }
  }

  // =========================================================
  // 11. REAL-TIME 60-SECOND TARIFF ENGINE (QUOTE CALCULATOR)
  // =========================================================
  const calcWrapper = document.querySelector('.calculator-page-wrapper');

  if (calcWrapper) {
    const areaSlider      = document.getElementById('floorAreaRange');
    const areaDisplay     = document.getElementById('areaDisplay');
    const sliderFillTrack = document.getElementById('sliderFillTrack');
    const typologies      = document.querySelectorAll('input[name="calc_typology"]');

    const chkPlanning     = document.getElementById('chk_planning');
    const chkArchitecture = document.getElementById('chk_architecture');
    const chkStructural   = document.getElementById('chk_structural');
    const chkSurveys      = document.getElementById('chk_surveys');
    const chkManagement   = document.getElementById('chk_management');

    const boxPlanning     = document.getElementById('box_planning');
    const boxArchitecture = document.getElementById('box_architecture');
    const boxStructural   = document.getElementById('box_structural');
    const boxSurveys      = document.getElementById('box_surveys');
    const boxManagement   = document.getElementById('box_management');

    const feePlanningEl   = document.getElementById('fee_planning');
    const feeArchEl       = document.getElementById('fee_architecture');
    const feeStructEl     = document.getElementById('fee_structural');
    const feeSurveysEl    = document.getElementById('fee_surveys');
    const feeMgmtEl       = document.getElementById('fee_management');

    const summaryList        = document.getElementById('summaryList');
    const displaySubtotal    = document.getElementById('displaySubtotal');
    const displayVat         = document.getElementById('displayVat');
    const displayTotal       = document.getElementById('displayGrandTotal');
    const displaySchemeTitle = document.getElementById('displaySchemeTitle');
    const displaySchemeArea  = document.getElementById('displaySchemeArea');

    const postScope      = document.getElementById('postScope');
    const postSqm        = document.getElementById('postSqm');
    const postServices   = document.getElementById('postServices');
    const postSubtotal   = document.getElementById('postSubtotal');
    const postVat        = document.getElementById('postVat');
    const postGrandTotal = document.getElementById('postGrandTotal');

    const presetParam = (calcWrapper.getAttribute('data-preset-service') || '').toLowerCase();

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

      if (boxPlanning && chkPlanning)         boxPlanning.classList.toggle('is-selected', chkPlanning.checked);
      if (boxArchitecture && chkArchitecture) boxArchitecture.classList.toggle('is-selected', chkArchitecture.checked);
      if (boxStructural && chkStructural)     boxStructural.classList.toggle('is-selected', chkStructural.checked);
      if (boxSurveys && chkSurveys)           boxSurveys.classList.toggle('is-selected', chkSurveys.checked);
      if (boxManagement && chkManagement)     boxManagement.classList.toggle('is-selected', chkManagement.checked);

      let subtotal = 0;
      let summaryHtml = '';
      const activeServices = [];

      if (chkPlanning && chkPlanning.checked) {
        subtotal += feePlanning;
        activeServices.push('Town Planning');
        summaryHtml += '<div class="summary-item"><span>Town Planning &amp; Prior Approval</span><strong>£' + feePlanning.toFixed(2) + '</strong></div>';
      }
      if (chkArchitecture && chkArchitecture.checked) {
        subtotal += feeArchitecture;
        activeServices.push('Architecture');
        summaryHtml += '<div class="summary-item"><span>Architectural Design &amp; 3D Modeling</span><strong>£' + feeArchitecture.toFixed(2) + '</strong></div>';
      }
      if (chkStructural && chkStructural.checked) {
        subtotal += feeStructural;
        activeServices.push('Structural Calculations');
        summaryHtml += '<div class="summary-item"><span>Structural Calculations &amp; Design</span><strong>£' + feeStructural.toFixed(2) + '</strong></div>';
      }
      if (chkSurveys && chkSurveys.checked) {
        subtotal += feeSurveys;
        activeServices.push('Party Wall & Surveys');
        summaryHtml += '<div class="summary-item"><span>Party Wall &amp; Building Surveys</span><strong>£' + feeSurveys.toFixed(2) + '</strong></div>';
      }
      if (chkManagement && chkManagement.checked) {
        subtotal += feeManagement;
        activeServices.push('Project Management');
        summaryHtml += '<div class="summary-item"><span>Project &amp; Site Management</span><strong>£' + feeManagement.toFixed(2) + '</strong></div>';
      }

      if (activeServices.length === 0) {
        summaryHtml = '<div class="summary-item summary-item-empty"><em>Please select at least one discipline above.</em></div>';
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

    const leadForm = document.getElementById('calculatorDirectForm');
    if (leadForm) {
      leadForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const name    = document.getElementById('leadName').value.trim();
        const email   = document.getElementById('leadEmail').value.trim();
        const phone   = document.getElementById('leadPhone').value.trim();
        const btn     = document.getElementById('btnSubmitEstimateLead');
        const btnText = document.getElementById('btnSubmitLeadText');
        const status  = document.getElementById('calcStatusMessage');

        if (!name || !email || !phone) {
          status.classList.remove('is-hidden');
          status.classList.add('is-error');
          status.innerText = 'Please complete all required fields marked with an asterisk (*).';
          return;
        }

        if (btn) btn.disabled = true;
        if (btnText) btnText.innerText = 'Locking Estimate & Transmitting...';

        setTimeout(function() {
          status.classList.remove('is-hidden', 'is-error');
          status.innerText = 'Thank you, ' + name + '. Your calculated configuration (' + postGrandTotal.value + ') has been registered. Our directors will review your scope and provide preliminary feasibility feedback within 24 business hours.';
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
  const projectFilterBtns = document.querySelectorAll('.filter-btn');
  const projectCards      = document.querySelectorAll('.project-card');

  if (projectFilterBtns.length > 0 && projectCards.length > 0) {
    projectFilterBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        projectFilterBtns.forEach(function(b) {
          b.classList.remove('active');
          b.setAttribute('aria-pressed', 'false');
        });
        this.classList.add('active');
        this.setAttribute('aria-pressed', 'true');

        const filter = this.getAttribute('data-filter');

        projectCards.forEach(function(card) {
          if (filter === 'all' || card.getAttribute('data-category') === filter) {
            card.classList.remove('is-hidden-card');
          } else {
            card.classList.add('is-hidden-card');
          }
        });
      });
    });
  }

  // Regional Project Management Google Map Switcher
  const hubItems  = document.querySelectorAll('.hub-item');
  const mapIframe = document.getElementById('regionalMapIframe');

  if (hubItems.length > 0 && mapIframe) {
    const hubLocations = {
      newport: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.4734005888!2d-3.0805569!3d51.5877429!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4871e44fefb4d7f5%3A0x6b9d62d2948bc8c4!2sNewport%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000000!5m2!1sen!2suk',
      bristol: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d80016.92989269785!2d-2.6841289!3d51.4684534!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4871836681b3d861%3A0x8ee4b22e4b9ad71f!2sBristol%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000001!5m2!1sen!2suk',
      london:  'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d158858.4734005888!2d-0.4500000!3d51.5000000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4876722026197171%3A0xb35a3962635905d!2sHayes%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000002!5m2!1sen!2suk',
      north:   'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d151248.8893708307!2d-1.617439!3d53.800755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48795c1e49c5e317%3A0x89292a83e07f9c9!2sLeeds%2C%20UK!5e0!3m2!1sen!2suk!4v1710000000003!5m2!1sen!2suk'
    };

    hubItems.forEach(function(item) {
      item.addEventListener('click', function() {
        hubItems.forEach(function(h) { h.classList.remove('is-active'); });
        this.classList.add('is-active');

        const hub = this.getAttribute('data-hub');
        if (hubLocations[hub]) {
          mapIframe.src = hubLocations[hub];
        }
      });
    });
  }

  // Fullscreen Lightbox Controls
  const galleryItems     = document.querySelectorAll('.gallery-item');
  const lightboxModal    = document.getElementById('galleryLightbox');
  const lightboxImage    = document.getElementById('lightboxImage');
  const lightboxTitle    = document.getElementById('lightboxTitle');
  const lightboxDesc     = document.getElementById('lightboxDesc');
  const closeLightboxBtn = document.getElementById('closeGalleryLightboxBtn');

  if (lightboxModal && galleryItems.length > 0) {
    function closeGalleryLightbox() {
      lightboxModal.classList.remove('is-open');
      document.body.style.overflow = '';
    }

    galleryItems.forEach(function(item) {
      item.addEventListener('click', function() {
        const src   = this.getAttribute('data-lightbox-src');
        const title = this.getAttribute('data-lightbox-title');
        const desc  = this.getAttribute('data-lightbox-desc');

        if (src && lightboxImage && lightboxTitle && lightboxDesc) {
          lightboxImage.src       = src;
          lightboxTitle.innerText = title || '';
          lightboxDesc.innerText  = desc || '';
          lightboxModal.classList.add('is-open');
          document.body.style.overflow = 'hidden';
        }
      });
    });

    if (closeLightboxBtn) {
      closeLightboxBtn.addEventListener('click', closeGalleryLightbox);
    }

    lightboxModal.addEventListener('click', function(e) {
      if (e.target === lightboxModal) {
        closeGalleryLightbox();
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && lightboxModal.classList.contains('is-open')) {
        closeGalleryLightbox();
      }
    });
  }
});