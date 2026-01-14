// Initialize Google Translate
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'en,th,zh-CN,ja,ko,fr,de,ru',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');
}

// Load Google Translate Script
(function () {
    var gtScript = document.createElement('script');
    gtScript.type = 'text/javascript';
    gtScript.async = true;
    gtScript.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
    var s = document.getElementsByTagName('script')[0];
    s.parentNode.insertBefore(gtScript, s);
})();

// Custom Language Selector Logic
let retryCount = 0;
function selectLanguage(langCode) {
    const combo = document.querySelector('.goog-te-combo');

    if (combo) {
        combo.value = langCode;
        combo.dispatchEvent(new Event('change'));

        // Visual Feedback
        document.querySelectorAll('.lang-card').forEach(card => card.classList.remove('active'));

        // Save for currency logic
        localStorage.setItem('selected_lang', langCode);

        // Dispatch event for script.js to update currency
        window.dispatchEvent(new CustomEvent('languageChanged', { detail: { lang: langCode } }));

        console.log("Language changed to:", langCode);
        retryCount = 0;
    } else {
        if (retryCount < 10) {
            console.log("Widget not ready, retrying...");
            retryCount++;
            setTimeout(() => selectLanguage(langCode), 300); // Retry every 300ms
        } else {
            alert("Translation service is taking too long to load. Please refresh the page. 🌐");
            retryCount = 0;
        }
    }
}
