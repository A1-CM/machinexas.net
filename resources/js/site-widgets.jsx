import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';
import { FaFacebookF, FaLinkedinIn, FaYoutube } from 'react-icons/fa';
import { SiMedium } from 'react-icons/si';
import '../css/site-widgets.css';

function SocialLinks() {
    const socialLinks = [
        { name: 'YouTube', Icon: FaYoutube },
        { name: 'LinkedIn', Icon: FaLinkedinIn },
        { name: 'Medium', Icon: SiMedium },
        { name: 'Facebook', Icon: FaFacebookF },
    ];

    return (
        <div className="social-icons">
            {socialLinks.map(({ name, Icon }) => (
                <span className="social-icon-placeholder" key={name} title={`${name} profile coming soon`} aria-label={`${name} profile coming soon`}>
                    <Icon aria-hidden="true" />
                </span>
            ))}
        </div>
    );
}

function SupportBubble() {
    const [isOpen, setIsOpen] = useState(false);

    return (
        <div className="support-widget">
            {isOpen && (
                <section className="support-panel" aria-labelledby="support-title">
                    <div className="support-panel-heading">
                        <div>
                            <p className="support-kicker">Machinexas support</p>
                            <h2 id="support-title">How can we help?</h2>
                        </div>
                        <button type="button" className="support-close" onClick={() => setIsOpen(false)} aria-label="Close support panel">×</button>
                    </div>
                    <p>Send our team a note and we’ll follow up by email. You can also browse the product overview or common questions.</p>
                    <a className="support-email" href="mailto:hello@machinexas.net">Email hello@machinexas.net</a>
                    <a className="support-secondary" href="/#contact">Open contact form <span aria-hidden="true">↗</span></a>
                    <a className="support-secondary" href="/#faq">Read common questions <span aria-hidden="true">↗</span></a>
                </section>
            )}
            <button type="button" className="support-launcher" onClick={() => setIsOpen((open) => !open)} aria-expanded={isOpen} aria-label={isOpen ? 'Close support' : 'Open customer support'}>
                <span className="support-launcher-dot" aria-hidden="true"></span>
                <span>{isOpen ? 'Close' : 'Need help?'}</span>
            </button>
        </div>
    );
}

const socialRoot = document.getElementById('site-social-icons');
if (socialRoot) {
    createRoot(socialRoot).render(<SocialLinks />);
}

const supportRoot = document.getElementById('site-support-widget');
if (supportRoot) {
    createRoot(supportRoot).render(<SupportBubble />);
}

const menuToggle = document.querySelector('[data-marketing-menu-toggle]');
const marketingNav = document.querySelector('[data-marketing-nav]');
menuToggle?.addEventListener('click', () => {
    const isExpanded = menuToggle.getAttribute('aria-expanded') !== 'true';
    menuToggle.setAttribute('aria-expanded', String(isExpanded));
    marketingNav?.classList.toggle('is-open', isExpanded);
});

document.querySelectorAll('.hero-cta').forEach((button) => {
    button.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const bounds = button.getBoundingClientRect();
        button.style.setProperty('--pointer-x', `${event.clientX - bounds.left}px`);
        button.style.setProperty('--pointer-y', `${event.clientY - bounds.top}px`);
    });

    button.addEventListener('pointerleave', () => {
        button.style.removeProperty('--pointer-x');
        button.style.removeProperty('--pointer-y');
    });
});
