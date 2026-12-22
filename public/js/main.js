/* ==========================================================================
   Corporate Portfolio JavaScript - Supriyo Midday (CCIE #65136)
   Wired to public/assets/Logo/, public/assets/certificatesdetails/ & gallery/
   ========================================================================== */

function createLocalPlaceholder(label, subtitle = "Upload image to assets/", width = 400, height = 350) {
    const svg = `<svg xmlns="http://w3.org" width="${width}" height="${height}" viewBox="0 0 ${width} ${height}">
        <rect width="100%" height="100%" fill="#f1f5f9"/>
        <rect x="16" y="16" width="${width - 32}" height="${height - 32}" fill="none" stroke="#94a3b8" stroke-width="2" stroke-dasharray="6,6" rx="8"/>
        <text x="50%" y="46%" dominant-baseline="middle" text-anchor="middle" fill="#0f172a" font-family="sans-serif" font-size="18" font-weight="bold">${label}</text>
        <text x="50%" y="56%" dominant-baseline="middle" text-anchor="middle" fill="#0d6efd" font-family="monospace" font-size="12">${subtitle}</text>
    </svg>`;
    return `data:image/svg+xml;charset=UTF-8,${encodeURIComponent(svg)}`;
}

// 1. All 8 Certifications paired with your Logo folder images & PDF files
const certificates = [
    {
        id: "ccie-security",
        title: "Cisco Certified Internetwork Expert (CCIE Security)",
        issuer: "Cisco Systems",
        credentialId: "CCIE #65136",
        category: "security",
        logo: "assets/Logo/ccie_security.jpg",
        pdf: "assets/certificatedetails/CCIE_Security_certificate.pdf",
        description: "Expert-level certification validating end-to-end architecture, deployment, and troubleshooting of complex enterprise security solutions."
    },
    {
        id: "ccnp-security",
        title: "Cisco Certified Network Professional (CCNP Security)",
        issuer: "Cisco Systems",
        credentialId: "Cisco Certified",
        category: "security",
        logo: "assets/Logo/Cisco_Specialist_Security.jpg",
        pdf: "assets/certificatedetails/Cisco_Certified_Network_Professional_Enterprise_certificate.pdf",
        description: "Professional-level validation in securing enterprise networks across firewalls, VPNs, identity services, and threat defense."
    },
    {
        id: "pcnse",
        title: "Palo Alto Networks Certified Network Security Engineer (PCNSE)",
        issuer: "Palo Alto Networks",
        credentialId: "PCNSE",
        category: "security",
        logo: "assets/Logo/Palo Alto PCNSE.jpg",
        pdf: "assets/certificatedetails/PCNSE_Cert.pdf",
        description: "Validated expertise in designing, deploying, configuring, maintaining, and troubleshooting Palo Alto Next-Generation Firewalls."
    },
    {
        id: "ccs-security-core",
        title: "Cisco Certified Specialist - Security Core",
        issuer: "Cisco Systems",
        credentialId: "SCOR Specialist",
        category: "enterprise",
        logo: "assets/Logo/Cisco_Specialist_Security.jpg",
        pdf: "assets/certificatedetails/Cisco_Certified_Specialist_Security_Core_certificate.pdf",
        description: "Specialized certification covering core security technologies including network security, cloud security, and endpoint protection."
    },
    {
        id: "ccs-enterprise-core",
        title: "Cisco_Certified_Specialist_Enterprise_Core",
        issuer: "Cisco Systems",
        credentialId: "ENCOR Specialist",
        category: "enterprise",
        logo: "assets/Logo/CCNP_Enterprise.jpg",
        pdf: "assets/certificatedetails/Cisco_Certified_Specialist_Enterprise_Core_certificate.pdf",
        description: "Validated knowledge of implementing core enterprise network technologies including dual-stack architecture, virtualization, and assurance."
    },
    {
        id: "ccs-enterprise-adv",
        title: "Cisco Certified Specialist - Enterprise Advanced Infrastructure Implementation",
        issuer: "Cisco Systems",
        credentialId: "ENARSI Specialist",
        category: "enterprise",
        logo: "assets/Logo/Cisco_Specialist_Enterprise.jpg",
        pdf: "assets/certificatedetails/Cisco_Certified_Specialist _Enterprise_Advanced_Infrastructure_certificate.pdf",
        description: "Specialized proficiency in implementing and troubleshooting advanced routing technologies including Layer 3 VPN, EIGRP, OSPF, and BGP."
    },
    {
        id: "ccs-sdwan",
        title: "Cisco Certified Specialist - Enterprise SD-WAN Implementation",
        issuer: "Cisco Systems",
        credentialId: "ENSDWI Specialist",
        category: "enterprise",
        logo: "assets/Logo/Cisco_Specialist_Enterprise.jpg",
        pdf: "assets/certificatedetails/Cisco_Certified_Specialist_Enterprise_SD_WAN_certificate.pdf",
        description: "Validated expertise in designing, deploying, configuring, and managing Cisco SD-WAN solutions in large-scale live networks."
    },
    {
        id: "itil",
        title: "ITIL v4 Foundation",
        issuer: "AXELOS / PeopleCert",
        credentialId: "IT Service Management",
        category: "management",
        logo: "assets/Logo/ITIL-4-Foundation.png",
        pdf: "assets/certificatedetails/ITIL.pdf",
        description: "Industry-standard framework for aligning IT infrastructure operations and service delivery with enterprise business goals."
    }
];

// 2. Additional Photos Provision (Place images inside public/assets/gallery/)
const galleryPhotos = [
    {
        title: "Enterprise Core & Firewall Rack Architecture",
        image: "assets/Gallery/1.jpg",
        description: "Hardware rack deployment and structured cabling for multi-site enterprise routing and NGFW redundancy."
    },
    {
        title: "SD-WAN & BGP Multi-Homed Topology Design",
        image: "assets/Gallery/2.jpg",
        description: "Logical network architecture blueprint showcasing dual-ISP BGP peering, SD-WAN overlays, and Zero-Trust segmentation."
    },
    {
        title: "Data Center Switching & Security Operations",
        image: "assets/Gallery/3.jpg",
        description: "High-availability core switching infrastructure and centralized security management console."
    }
];




document.addEventListener("DOMContentLoaded", () => {
    const certGrid = document.getElementById("certificateGrid");
    const galleryGrid = document.getElementById("photoGalleryGrid");
    const filterButtons = document.querySelectorAll(".filter-btn");

    const certModalEl = document.getElementById("certModal");
    const certModal = (certModalEl && typeof bootstrap !== "undefined") ? new bootstrap.Modal(certModalEl) : null;

    const photoModalEl = document.getElementById("photoModal");
    const photoModal = (photoModalEl && typeof bootstrap !== "undefined") ? new bootstrap.Modal(photoModalEl) : null;

    // 1. Profile Photo Fallback
    const profileImg = document.querySelector("[data-fallback='profile']");
    if (profileImg) {
        const applyFallback = () => {
            profileImg.src = createLocalPlaceholder("Supriyo Midday", "Add assets/profile/profile-photo.jpg", 360, 360);
        };
        profileImg.addEventListener("error", applyFallback);
        if (profileImg.complete && profileImg.naturalWidth === 0) {
            applyFallback();
        }
    }

    // 2. Render Certifications
    function renderCertificates(filter = "all") {
        if (!certGrid) return;
        certGrid.innerHTML = "";

        const filtered = filter === "all"
            ? certificates
            : certificates.filter(c => c.category === filter);

        filtered.forEach(cert => {
            const encodedPdf = encodeURI(cert.pdf);
            const encodedLogo = encodeURI(cert.logo);

            const col = document.createElement("div");
            col.className = "col-md-6 col-lg-3";
            col.innerHTML = `
            <div role="button" class="card h-100 border rounded-4 shadow-sm interactive-card overflow-hidden">
                <div class="cert-logo-box">
                    <span class="badge bg-light text-dark border position-absolute top-0 end-0 m-2">
                        <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>PDF
                    </span>
                    <img src="${encodedLogo}" alt="${cert.title}" loading="lazy" class="w-100 h-100">
                </div>
                <div class="card-body d-flex flex-column p-3">
                    <span class="badge bg-primary-subtle text-primary align-self-start mb-2">${cert.credentialId}</span>
                    <h6 class="fw-bold mb-1">${cert.title}</h6>
                    <p class="small text-muted mt-auto mb-0">${cert.issuer}</p>
                </div>
            </div>
            `;

            const img = col.querySelector("img");
            img.addEventListener("error", () => {
                img.src = createLocalPlaceholder(cert.credentialId, cert.issuer, 300, 150);
            });

            col.querySelector(".interactive-card").addEventListener("click", () => {
                if (certModal) {
                    document.getElementById("modalCertTitle").textContent = cert.title;
                    document.getElementById("modalCertIssuer").textContent = `${cert.issuer} • ${cert.credentialId}`;
                    document.getElementById("modalCertPdf").src = encodedPdf;
                    document.getElementById("modalCertDownload").href = encodedPdf;
                    document.getElementById("modalCertDesc").textContent = cert.description;
                    certModal.show();
                } else {
                    window.open(encodedPdf, "_blank");
                }
            });

            certGrid.appendChild(col);
        });
    }

    // 3. Render Gallery Photos
    function renderGallery() {
        if (!galleryGrid) return;
        galleryGrid.innerHTML = "";

        galleryPhotos.forEach(photo => {
            const encodedImg = encodeURI(photo.image);
            console.log(encodedImg)
            const fallbackSrc = createLocalPlaceholder(photo.title, "assets/gallery/", 600, 360);

            const col = document.createElement("div");
            col.className = "col-md-6 col-lg-4";
            col.innerHTML = `
                <div class="card h-100 border rounded-4 shadow-sm interactive-card overflow-hidden">
                    <img src="${encodedImg}" alt="${photo.title}" class="gallery-thumb w-100 h-auto p-2" loading="lazy">
                    <div class="card-body">
                        <h6 class="fw-bold mb-1">${photo.title}</h6>
                        <p class="small text-muted mb-0">${photo.description}</p>
                    </div>
                </div>
            `;

            const img = col.querySelector("img");
            img.addEventListener("error", () => {
                img.src = fallbackSrc;
            });

            col.querySelector(".interactive-card").addEventListener("click", () => {
                if (!photoModal) return;
                document.getElementById("modalPhotoTitle").textContent = photo.title;
                const modalImg = document.getElementById("modalPhotoImg");
                modalImg.onerror = () => { modalImg.src = fallbackSrc; };
                modalImg.src = encodedImg;
                document.getElementById("modalPhotoDesc").textContent = photo.description;
                photoModal.show();
            });

            galleryGrid.appendChild(col);
        });
    }

    // 4. Filter Buttons
    filterButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            filterButtons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");
            renderCertificates(btn.dataset.filter);
        });
    });

    // 5. Auto-close Bootstrap Mobile Navbar on Link Click
    const mainNavbar = document.getElementById("mainNavbar");
    if (mainNavbar && typeof bootstrap !== "undefined") {
        const bsCollapse = new bootstrap.Collapse(mainNavbar, { toggle: false });
        document.querySelectorAll("#mainNavbar .nav-link").forEach(link => {
            link.addEventListener("click", () => {
                if (mainNavbar.classList.contains("show")) {
                    bsCollapse.hide();
                }
            });
        });
    }

    // 6. Clear PDF iframe on Modal Close
    if (certModalEl) {
        certModalEl.addEventListener("hidden.bs.modal", () => {
            const frame = document.getElementById("modalCertPdf");
            if (frame) frame.src = "";
        });
    }

    // 7. Contact Form Submission Feedback
    const contactForm = document.getElementById("contactForm");
    if (contactForm) {
        contactForm.addEventListener("submit", (e) => {
            e.preventDefault();
            const feedback = document.getElementById("formFeedback");
            if (feedback) {
                feedback.textContent = "Thank you! Your message has been recorded.";
                setTimeout(() => { feedback.textContent = ""; }, 5000);
            }
            contactForm.reset();
        });
    }

    // 8. Footer Year & Initial Render
    const yearEl = document.getElementById("year");
    if (yearEl) yearEl.textContent = new Date().getFullYear();

    renderCertificates();
    renderGallery();
    });

    // 8. AOS Initialization
    AOS.init();


    // =========================================================
    // CONTACT FORM SUBMISSION
    // =========================================================

    // document.addEventListener("DOMContentLoaded", function () {
        const contactForm = document.getElementById("contactForm");
        const feedbackEl = document.getElementById("formFeedback");

        if (contactForm) {
            contactForm.addEventListener("submit", async function (e) {
                e.preventDefault();
                console.log("Form Submitted")
                const form = this;
                const submitBtn = form.querySelector('button[type="submit"]');
                if (!submitBtn) return;

                // Reset feedback message
                if (feedbackEl) {
                    feedbackEl.textContent = "";
                    feedbackEl.className = "small";
                }

                // Browser validation
                if (!form.checkValidity()) {
                    form.classList.add("was-validated");
                    return;
                }

                const nameInput = document.getElementById("fullName");
                const emailInput = document.getElementById("corporateEmail");
                const subjectInput = document.getElementById("subject");
                const messageInput = document.getElementById("message");

                console.log(nameInput.value)
                console.log(emailInput.value)
                console.log(subjectInput.value)
                console.log(messageInput.value)


                if (!nameInput || !emailInput || !subjectInput || !messageInput) {
                    console.error("Required contact form fields are missing.");
                    return;
                }

                const originalBtnText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Sending...';

                try {
                    const formData = new FormData();
                    formData.append("name", nameInput.value.trim());
                    formData.append("email", emailInput.value.trim());
                    formData.append("subject", subjectInput.value.trim());
                    formData.append("message", messageInput.value.trim());
                    console.log("formdata is", formData.values)

                    const response = await fetch("contact-handler.php", {
                        method: "POST",
                        body: formData,
                        credentials: "same-origin"
                    });

                    const responseText = await response.text();
                    let data;

                    try {
                        data = JSON.parse(responseText);
                    } catch (jsonError) {
                        console.error("Contact handler raw response:", responseText);
                        throw new Error("Invalid server response.");
                    }

                    const isSuccess = data.status === "success" || data.success === true;

                    if (response.ok && isSuccess) {
                        if (feedbackEl) {
                            feedbackEl.className = "small text-info fw-semibold";
                            feedbackEl.textContent = data.message || "Thank you! Your message has been sent.";
                        }
                        form.reset();
                        form.classList.remove("was-validated");
                    } else {
                        if (feedbackEl) {
                            feedbackEl.className = "small text-danger fw-semibold";
                            feedbackEl.textContent = data.message || "Unable to send your message.";
                        }
                    }
                } catch (error) {
                    console.error("Contact form submission error:", error);
                    if (feedbackEl) {
                        feedbackEl.className = "small text-danger fw-semibold";
                        feedbackEl.textContent = "Server error. Please try again later.";
                    }
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            });
        }
    // });

