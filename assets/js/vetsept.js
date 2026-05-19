document.addEventListener('DOMContentLoaded', () => {
    const kitModal = document.getElementById('fx-kit-modal');
    const mainContent = document.getElementById('main-content');
    const openKitButtons = document.querySelectorAll('[data-open-kit-modal]');
    const modalNameSpan = kitModal?.querySelector('#fx-kit-modal-name');
    const emailBtn = kitModal?.querySelector('#fx-kit-modal-email-btn');
    const waForm = kitModal?.querySelector('#fx-kit-whatsapp-form');
    const qtyInput = kitModal?.querySelector('#kw_qty');
    const btnMinus = kitModal?.querySelector('#kw_qty_minus');
    const btnPlus = kitModal?.querySelector('#kw_qty_plus');
    const addressInput = kitModal?.querySelector('#kw_address');
    const btnGeolocate = kitModal?.querySelector('#fx_btn_geolocate');
    const modalOverlay = kitModal?.querySelector('.fx-modal-overlay');
    const closeButtons = kitModal ? Array.from(kitModal.querySelectorAll('[data-close-kit-modal]')) : [];

    let currentKitName = '';
    let focusableElements = [];
    let firstFocusable = null;
    let lastFocusable = null;
    let activeTrigger = null;

    const updateFocusableElements = () => {
        if (!kitModal) return;
        focusableElements = Array.from(
            kitModal.querySelectorAll('button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')
        ).filter((el) => el.offsetParent !== null || el === document.activeElement);
        firstFocusable = focusableElements[0] || null;
        lastFocusable = focusableElements[focusableElements.length - 1] || null;
    };

    const openModal = (kitName, trigger) => {
        if (!kitModal) return;
        currentKitName = kitName || 'Kit Vetsept';
        if (modalNameSpan) {
            modalNameSpan.textContent = currentKitName;
        }
        if (waForm) {
            waForm.reset();
        }
        if (qtyInput) {
            qtyInput.value = '1';
        }
        kitModal.classList.add('is-active');
        kitModal.setAttribute('aria-hidden', 'false');
        if (mainContent) {
            mainContent.setAttribute('aria-hidden', 'true');
        }
        activeTrigger = trigger || null;
        updateFocusableElements();
        if (firstFocusable) {
            firstFocusable.focus();
        }
    };

    const closeModal = () => {
        if (!kitModal) return;
        kitModal.classList.remove('is-active');
        kitModal.setAttribute('aria-hidden', 'true');
        if (mainContent) {
            mainContent.setAttribute('aria-hidden', 'false');
        }
        if (activeTrigger) {
            activeTrigger.focus();
        }
        activeTrigger = null;
    };

    const handleKeydown = (event) => {
        if (!kitModal?.classList.contains('is-active')) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();
            return;
        }

        if (event.key === 'Tab') {
            if (!firstFocusable || !lastFocusable) {
                event.preventDefault();
                return;
            }
            if (event.shiftKey && document.activeElement === firstFocusable) {
                event.preventDefault();
                lastFocusable.focus();
            } else if (!event.shiftKey && document.activeElement === lastFocusable) {
                event.preventDefault();
                firstFocusable.focus();
            }
        }
    };

    const validateForm = () => {
        if (!waForm) return false;
        let valid = true;
        const name = waForm.querySelector('#kw_name')?.value.trim();
        const email = waForm.querySelector('#kw_email')?.value.trim();
        const address = waForm.querySelector('#kw_address')?.value.trim();

        const errorName = waForm.querySelector('#error-name');
        const errorEmail = waForm.querySelector('#error-email');

        if (errorName) errorName.style.display = 'none';
        if (errorEmail) errorEmail.style.display = 'none';

        if (!name) {
            if (errorName) errorName.style.display = 'block';
            valid = false;
        }
        const emailRegex = /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/;
        if (!email || !emailRegex.test(email)) {
            if (errorEmail) errorEmail.style.display = 'block';
            valid = false;
        }
        if (!address) {
            alert('Por favor ingresa la dirección de entrega');
            valid = false;
        }
        return valid;
    };

    openKitButtons.forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            const kitName = button.getAttribute('data-kit-name') || 'Kit Vetsept';
            openModal(kitName, button);
        });
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            closeModal();
        });
    });

    if (modalOverlay) {
        modalOverlay.addEventListener('click', (event) => {
            if (event.target === modalOverlay) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', handleKeydown);

    if (btnMinus) {
        btnMinus.addEventListener('click', () => {
            let current = parseInt(qtyInput?.value, 10) || 1;
            if (current > 1 && qtyInput) {
                qtyInput.value = String(current - 1);
            }
        });
    }

    if (btnPlus) {
        btnPlus.addEventListener('click', () => {
            let current = parseInt(qtyInput?.value, 10) || 1;
            if (qtyInput) {
                qtyInput.value = String(current + 1);
            }
        });
    }

    if (btnGeolocate) {
        btnGeolocate.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocalización no es soportada por este navegador.');
                return;
            }

            btnGeolocate.classList.add('is-loading');
            btnGeolocate.disabled = true;

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;

                    try {
                        const response = await fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`
                        );
                        const data = await response.json();
                        if (data?.display_name) {
                            addressInput.value = data.display_name;
                        } else {
                            addressInput.value = `${lat}, ${lon}`;
                        }
                    } catch (error) {
                        console.error(error);
                        addressInput.value = `${lat}, ${lon}`;
                    }

                    btnGeolocate.classList.remove('is-loading');
                    btnGeolocate.disabled = false;
                },
                (error) => {
                    console.error(error);
                    alert('No pudimos acceder a tu ubicación. Por favor escríbela manualmente o verifica que tengas el GPS activado.');
                    btnGeolocate.classList.remove('is-loading');
                    btnGeolocate.disabled = false;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0,
                }
            );
        });
    }

    if (waForm) {
        waForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (!validateForm()) {
                return;
            }

            const name = waForm.querySelector('#kw_name')?.value.trim();
            const email = waForm.querySelector('#kw_email')?.value.trim();
            const address = waForm.querySelector('#kw_address')?.value.trim();
            const qty = qtyInput?.value || '1';
            const waNumber = '5215522421911';

            const msg = `Hola VETSEPT,%0A%0AMe interesa solicitar el siguiente paquete:%0A%0A*${currentKitName}*%0ACantidad: *${qty}*%0A%0AMis datos:%0A- Nombre: ${name}%0A- Correo: ${email}%0A- Dirección de entrega: ${address}%0A%0AQuedo atento a la información de pago y envío. Gracias.`;
            const waUrl = `https://wa.me/${waNumber.replace(/[^0-9]/g, '')}?text=${msg}`;

            if (window.vetseptTheme?.ajaxUrl) {
                const trackData = new FormData();
                trackData.append('action', 'vetsept_track_whatsapp_click');
                trackData.append('nonce', window.vetseptTheme.whatsappTrackNonce || '');
                trackData.append('source', `modal-kit-${encodeURIComponent(currentKitName)}`);
                trackData.append('target_url', waUrl);
                trackData.append('page_url', window.location.href);
                trackData.append('referrer', document.referrer || '');
                trackData.append('wa_name', name || '');
                trackData.append('wa_email', email || '');
                trackData.append('wa_address', address || '');
                trackData.append('wa_qty', qty);

                try {
                    await fetch(window.vetseptTheme.ajaxUrl, {
                        method: 'POST',
                        body: trackData,
                    });
                } catch (err) {
                    console.error('Tracking failed', err);
                }
            }

            window.open(waUrl, '_blank');
            closeModal();
        });
    }

    // Dynamic Carousel Scroll
    const carousel = document.getElementById('wa-carousel-slider');
    const prevBtn = document.getElementById('carousel-prev');
    const nextBtn = document.getElementById('carousel-next');
    
    if (carousel && prevBtn && nextBtn) {
        const getScrollCardWidth = () => {
            const card = carousel.querySelector('.wa-bubble');
            if (!card) return 320;
            const style = window.getComputedStyle(card);
            const gap = parseFloat(style.marginRight) || 20;
            return card.offsetWidth + gap;
        };
        prevBtn.addEventListener('click', () => { 
            carousel.scrollBy({ left: -getScrollCardWidth(), behavior: 'smooth' }); 
        });
        nextBtn.addEventListener('click', () => { 
            carousel.scrollBy({ left: getScrollCardWidth(), behavior: 'smooth' }); 
        });
    }
    // Pricing Card Toggle Features
    const pricingToggleBtn = document.querySelector('.pricing-toggle-btn');
    const pricingFeaturesCollapse = document.getElementById('kit-features-list');
    
    if (pricingToggleBtn && pricingFeaturesCollapse) {
        pricingToggleBtn.addEventListener('click', () => {
            const isExpanded = pricingToggleBtn.getAttribute('aria-expanded') === 'true';
            
            if (isExpanded) {
                pricingToggleBtn.setAttribute('aria-expanded', 'false');
                pricingFeaturesCollapse.classList.remove('is-open');
                pricingToggleBtn.innerHTML = 'Ver detalles de lo que incluye <span class="material-symbols-outlined">expand_more</span>';
            } else {
                pricingToggleBtn.setAttribute('aria-expanded', 'true');
                pricingFeaturesCollapse.classList.add('is-open');
                pricingToggleBtn.innerHTML = 'Ocultar detalles <span class="material-symbols-outlined">expand_less</span>';
            }
        });
    }

    // Contact Form AJAX Handler
    const contactForm = document.getElementById('fx-contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const responseDiv = document.getElementById('contact-form-response');
            
            if (submitBtn) submitBtn.disabled = true;
            if (responseDiv) {
                responseDiv.style.color = '#333';
                responseDiv.textContent = 'Enviando...';
            }

            const formData = new FormData(contactForm);
            formData.append('action', 'vetsept_ajax_contact_form');
            if (window.vetseptTheme?.contactFormNonce) {
                formData.append('nonce', window.vetseptTheme.contactFormNonce);
            }

            try {
                const response = await fetch(window.vetseptTheme?.ajaxUrl, {
                    method: 'POST',
                    body: formData,
                });
                const result = await response.json();
                
                if (result.success) {
                    contactForm.reset();
                    if (responseDiv) {
                        responseDiv.style.color = 'var(--color-green)';
                        responseDiv.textContent = '¡Mensaje enviado correctamente! Nos pondremos en contacto contigo pronto.';
                    }
                } else {
                    if (responseDiv) {
                        responseDiv.style.color = 'red';
                        responseDiv.textContent = result.data?.message || 'Error al enviar el mensaje. Intenta nuevamente.';
                    }
                }
            } catch (err) {
                console.error(err);
                if (responseDiv) {
                    responseDiv.style.color = 'red';
                    responseDiv.textContent = 'Ocurrió un error de red. Intenta nuevamente.';
                }
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    // Sticky CTA Bar — show after scrolling past first fold on mobile
    const stickyCTA = document.getElementById('sticky-cta-bar');
    if (stickyCTA) {
        const heroSection = document.querySelector('.hero');
        const showThreshold = heroSection ? heroSection.offsetHeight * 0.8 : 300;

        const handleStickyCTA = () => {
            if (window.innerWidth <= 767) {
                if (window.scrollY > showThreshold) {
                    stickyCTA.classList.add('is-visible');
                    document.body.classList.add('sticky-bar-active');
                } else {
                    stickyCTA.classList.remove('is-visible');
                    document.body.classList.remove('sticky-bar-active');
                }
            } else {
                stickyCTA.classList.remove('is-visible');
                document.body.classList.remove('sticky-bar-active');
            }
        };

        window.addEventListener('scroll', handleStickyCTA, { passive: true });
        window.addEventListener('resize', handleStickyCTA, { passive: true });
    }
});
