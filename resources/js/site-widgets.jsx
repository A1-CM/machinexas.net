import React from 'react';
import { createRoot } from 'react-dom/client';
import { FaFacebookF, FaLinkedinIn, FaYoutube } from 'react-icons/fa';
import { SiMedium } from 'react-icons/si';
import '../css/site-widgets.css';

function SocialLinks() {
    const socialLinks = [
        { name: 'YouTube', href: 'https://www.youtube.com/@Machinexas', Icon: FaYoutube },
        { name: 'LinkedIn', href: 'https://www.linkedin.com/company/machinexas', Icon: FaLinkedinIn },
        { name: 'Medium', href: 'https://medium.com/@Machinexas.net', Icon: SiMedium },
        { name: 'Facebook', href: 'https://www.facebook.com/Machinexas/', Icon: FaFacebookF },
    ];

    return (
        <div className="social-icons">
            {socialLinks.map(({ name, href, Icon }) => (
                href ? (
                    <a
                        className="social-icon-link"
                        key={name}
                        href={href}
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label={`Visit Machinexas on ${name} (opens in a new tab)`}
                        title={`Machinexas on ${name}`}
                    >
                        <Icon aria-hidden="true" />
                    </a>
                ) : (
                    <span className="social-icon-placeholder" key={name} title={`${name} profile coming soon`} aria-label={`${name} profile coming soon`}>
                        <Icon aria-hidden="true" />
                    </span>
                )
            ))}
        </div>
    );
}

const socialRoot = document.getElementById('site-social-icons');
if (socialRoot) {
    createRoot(socialRoot).render(<SocialLinks />);
}

const publicChatForm = document.querySelector('[data-public-chat-form]');
const publicChatTranscript = document.querySelector('[data-public-chat-transcript]');
const publicChatInput = document.querySelector('[data-public-chat-input]');
const publicChatError = document.querySelector('[data-public-chat-error]');
const publicChatHistory = [];
const publicChatToggle = document.querySelector('[data-public-chat-toggle]');
const publicChatWindow = document.querySelector('[data-public-chat-window]');
const publicChatClose = document.querySelector('[data-public-chat-close]');

function openPublicChat() {
    if (!publicChatToggle || !publicChatWindow) {
        return;
    }

    publicChatWindow.hidden = false;
    publicChatToggle.setAttribute('aria-expanded', 'true');
    publicChatInput?.focus();
}

function closePublicChat() {
    if (!publicChatToggle || !publicChatWindow) {
        return;
    }

    publicChatWindow.hidden = true;
    publicChatToggle.setAttribute('aria-expanded', 'false');
    publicChatToggle.focus();
}

publicChatToggle?.addEventListener('click', () => {
    if (publicChatWindow?.hidden) {
        openPublicChat();
    } else {
        closePublicChat();
    }
});
publicChatClose?.addEventListener('click', closePublicChat);
document.querySelectorAll('[data-public-chat-open]').forEach((button) => {
    button.addEventListener('click', openPublicChat);
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && publicChatWindow && !publicChatWindow.hidden) {
        closePublicChat();
    }
});

const cookieConsentBanner = document.getElementById('cookie-consent');
if (cookieConsentBanner && document.body) {
    const syncCookieBannerOffset = () => {
        const isVisible = !cookieConsentBanner.classList.contains('hidden');
        document.body.classList.toggle('cookie-consent-visible', isVisible);
        if (isVisible) {
            document.body.style.setProperty('--cookie-consent-height', `${cookieConsentBanner.getBoundingClientRect().height}px`);
        } else {
            document.body.style.removeProperty('--cookie-consent-height');
        }
    };

    syncCookieBannerOffset();
    new MutationObserver(syncCookieBannerOffset).observe(cookieConsentBanner, { attributes: true, attributeFilter: ['class'] });
}

document.querySelectorAll('[data-chat-suggestion]').forEach((suggestion) => {
    suggestion.addEventListener('click', () => {
        if (!publicChatInput || !publicChatForm) {
            return;
        }

        openPublicChat();
        publicChatInput.value = suggestion.dataset.chatSuggestion ?? '';
        publicChatForm.requestSubmit();
    });
});

publicChatForm?.addEventListener('submit', async (event) => {
    event.preventDefault();

    const message = publicChatInput?.value.trim();
    if (!message || !publicChatTranscript || !publicChatInput) {
        return;
    }

    const sendButton = publicChatForm.querySelector('button[type="submit"]');
    const csrfToken = publicChatForm.querySelector('input[name="_token"]')?.value;
    const userMessage = document.createElement('p');
    userMessage.className = 'public-chat-message user';
    userMessage.textContent = message;
    publicChatTranscript.append(userMessage);
    publicChatInput.value = '';
    publicChatInput.disabled = true;
    if (sendButton) {
        sendButton.disabled = true;
        sendButton.textContent = '…';
    }
    if (publicChatError) {
        publicChatError.hidden = true;
        publicChatError.textContent = '';
    }

    const waitingMessage = document.createElement('p');
    waitingMessage.className = 'public-chat-message assistant is-typing';
    waitingMessage.textContent = 'Thinking…';
    publicChatTranscript.append(waitingMessage);
    publicChatTranscript.scrollTop = publicChatTranscript.scrollHeight;

    try {
        const response = await fetch(publicChatForm.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken ?? '',
            },
            body: JSON.stringify({
                message,
                history: publicChatHistory.slice(-8),
            }),
        });
        const result = await response.json();
        waitingMessage.remove();

        if (!response.ok || typeof result.reply !== 'string') {
            throw new Error(result.message ?? 'The chatbot could not reply. Please try again.');
        }

        const assistantMessage = document.createElement('p');
        assistantMessage.className = 'public-chat-message assistant';
        assistantMessage.textContent = result.reply;
        publicChatTranscript.append(assistantMessage);
        publicChatHistory.push(
            { role: 'user', content: message },
            { role: 'assistant', content: result.reply },
        );
        publicChatTranscript.scrollTop = publicChatTranscript.scrollHeight;
    } catch (error) {
        waitingMessage.remove();
        if (publicChatError) {
            publicChatError.textContent = error instanceof Error ? error.message : 'The chatbot could not reply. Please try again.';
            publicChatError.hidden = false;
        }
    } finally {
        publicChatInput.disabled = false;
        publicChatInput.focus();
        if (sendButton) {
            sendButton.disabled = false;
            sendButton.textContent = 'Send';
        }
    }
});

const menuToggle = document.querySelector('[data-marketing-menu-toggle]');
const marketingNav = document.querySelector('[data-marketing-nav]');
const setMarketingMenuExpanded = (isExpanded) => {
    if (!menuToggle || !marketingNav) {
        return;
    }

    menuToggle.setAttribute('aria-expanded', String(isExpanded));
    menuToggle.setAttribute('aria-label', isExpanded ? 'Close navigation menu' : 'Open navigation menu');
    marketingNav.classList.toggle('is-open', isExpanded);
};

menuToggle?.addEventListener('click', () => {
    setMarketingMenuExpanded(menuToggle.getAttribute('aria-expanded') !== 'true');
});

marketingNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMarketingMenuExpanded(false));
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menuToggle?.getAttribute('aria-expanded') === 'true') {
        setMarketingMenuExpanded(false);
        menuToggle.focus();
    }
});

const sectionNavLinks = marketingNav?.querySelectorAll('[data-section-nav-link]') ?? [];
const navigableSections = Array.from(sectionNavLinks)
    .map((link) => ({ link, section: document.getElementById(link.dataset.sectionNavLink) }))
    .filter(({ section }) => section);

if (navigableSections.length > 0) {
    const updateActiveSection = () => {
        const headerHeight = document.querySelector('[data-marketing-header]')?.getBoundingClientRect().height ?? 0;
        const activeSection = window.scrollY + headerHeight + 48 >= document.documentElement.scrollHeight - window.innerHeight
            ? navigableSections.at(-1)?.section
            : navigableSections
                .filter(({ section }) => section.getBoundingClientRect().top <= headerHeight + 48)
                .at(-1)?.section;

        navigableSections.forEach(({ link, section }) => {
            const isActive = section === activeSection;
            link.classList.toggle('is-active', isActive);

            if (isActive) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    window.addEventListener('scroll', updateActiveSection, { passive: true });
    window.addEventListener('resize', updateActiveSection);
    window.addEventListener('hashchange', updateActiveSection);
    requestAnimationFrame(updateActiveSection);
}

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
