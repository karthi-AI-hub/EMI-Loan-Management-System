const API = {
    addCustomer: 'add_customer.php',
    updateCustomer: 'update_customer.php',
    getCustomers: 'get_customers.php',
    addLoan: 'add_loan.php',
    getLoans: 'get_loans.php',
    addPayment: 'add_payment.php',
    getPayments: 'get_payments.php'
};

async function apiGet(url) {
    const response = await fetch(url);
    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message || 'Request failed.');
    }

    return data.data;
}

async function apiPost(url, payload) {
    const body = new URLSearchParams(payload);

    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message || 'Request failed.');
    }

    return data;
}

function showMessage(elementId, text, isError = false) {
    const element = document.getElementById(elementId);
    if (!element) {
        return;
    }

    element.textContent = text;
    element.className = `message ${isError ? 'error' : 'success'}`;

    setTimeout(() => {
        element.className = 'message';
        element.textContent = '';
    }, 3000);
}

function formatMoney(value) {
    return Number(value || 0).toFixed(2);
}

function escapeHtml(value) {
    const str = String(value ?? '');
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function calculateWeeklyPayment(amount, weeks) {
    const amountNum = Number(amount);
    const weeksNum = Number(weeks);

    if (!amountNum || !weeksNum || weeksNum <= 0) {
        return '0.00';
    }

    return (amountNum / weeksNum).toFixed(2);
}

function parseIsoDate(dateStr) {
    const [year, month, day] = String(dateStr).split('-').map(Number);
    return new Date(year, (month || 1) - 1, day || 1);
}

function formatIsoDate(dateObj) {
    const year = dateObj.getFullYear();
    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
    const day = String(dateObj.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function addDays(baseDate, days) {
    const result = new Date(baseDate);
    result.setDate(result.getDate() + days);
    return result;
}

function calculatePaidInstallments(totalPaid, weeklyPayment, totalWeeks) {
    const paid = Number(totalPaid || 0);
    const weekly = Number(weeklyPayment || 0);
    const weeks = Number(totalWeeks || 0);

    if (weekly <= 0 || weeks <= 0 || paid <= 0) {
        return 0;
    }

    // Add tiny epsilon to protect against floating-point truncation (e.g. 999.999999 vs 1000).
    const completed = Math.floor((paid + 1e-9) / weekly);
    return Math.max(0, Math.min(completed, weeks));
}

function buildLoanDues(loan, referenceDate = new Date()) {
    const totalWeeks = Number(loan.total_weeks || 0);
    const weeklyPayment = Number(loan.weekly_payment || 0);
    const totalPaid = Number(loan.total_paid || 0);
    const totalRemaining = Number(loan.remaining || 0);
    const startDate = parseIsoDate(loan.start_date);

    const today = new Date(referenceDate);
    today.setHours(0, 0, 0, 0);

    const paidInstallments = calculatePaidInstallments(totalPaid, weeklyPayment, totalWeeks);

    let rollingRemaining = totalRemaining;
    const pastDues = [];
    const upcomingDues = [];

    for (let installmentNo = paidInstallments + 1; installmentNo <= totalWeeks; installmentNo += 1) {
        if (rollingRemaining <= 0) {
            break;
        }

        const dueDateObj = addDays(startDate, (installmentNo - 1) * 7);
        dueDateObj.setHours(0, 0, 0, 0);

        const dueAmount = Math.min(weeklyPayment, rollingRemaining);
        rollingRemaining = Math.max(rollingRemaining - dueAmount, 0);

        const dueItem = {
            installment_no: installmentNo,
            due_date: formatIsoDate(dueDateObj),
            due_amount: dueAmount
        };

        if (dueDateObj < today) {
            pastDues.push(dueItem);
        } else {
            upcomingDues.push(dueItem);
        }
    }

    return { paidInstallments, pastDues, upcomingDues };
}

function statusBadge(status) {
    const cls = String(status).toLowerCase() === 'completed' ? 'completed' : 'ongoing';
    return `<span class="badge ${cls}">${escapeHtml(status)}</span>`;
}

function setActiveNav() {
    const current = window.location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.nav-link').forEach((link) => {
        const href = link.getAttribute('href');
        if (href === current) {
            link.classList.add('active');
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    setActiveNav();
});
