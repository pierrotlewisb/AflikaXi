export const taux = { XOF: 1, USD: 0.0016, EUR: 0.0015 };

export function getLangueCourante() {
    return localStorage.getItem('langue') || 'FR';
}

export function setLangueCourante(nouvelleLangue) {
    localStorage.setItem('langue', nouvelleLangue);
    window.dispatchEvent(new CustomEvent('langue-changed', { detail: nouvelleLangue }));
}

export function convertirPrix(prixXOF, devise = 'XOF', langue = getLangueCourante()) {
    const montant = prixXOF * (taux[devise] || 1);
    const locales = {
        FR: 'fr-FR',
        EN: 'en-US'
    };
    const currencies = {
        XOF: 'XOF',
        USD: 'USD',
        EUR: 'EUR'
    };
    let locale = locales[langue] || 'fr-FR';
    let currency = currencies[devise] || 'XOF';

    return new Intl.NumberFormat(locale, {
        style: 'currency',
        currency,
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(montant);
}