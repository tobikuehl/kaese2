document.addEventListener('DOMContentLoaded', () => {
    const mailLinks = document.querySelectorAll('.js-protected-mail');

    mailLinks.forEach((link) => {
        const user = link.dataset.user;
        const domain = link.dataset.domain;
        const subject = link.dataset.subject;

        if (!user || !domain) return;

        const email = `${user}@${domain}`;
        let mailtoUrl = `mailto:${email}`;

        if (subject) {
            mailtoUrl += `?subject=${encodeURIComponent(subject)}`;
        }

        link.setAttribute('href', mailtoUrl);
        link.setAttribute('aria-label', `E-Mail an ${email} senden`);
    });
});
