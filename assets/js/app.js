
document.addEventListener('DOMContentLoaded', () => {
    // 1. Custom Modal Delete Confirmation
    const modal = document.getElementById('deleteModal');
    const modalMessage = document.getElementById('modalMessage');
    const cancelBtn = document.getElementById('cancelDeleteBtn');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    let activeDeleteForm = null;

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            activeDeleteForm = form;
            const title = form.getAttribute('data-title') || 'this Purok event';
            if (modalMessage) {
                modalMessage.textContent = '';
                const strong = document.createElement('strong');
                strong.textContent = `"${title}"`;
                modalMessage.append('Are you sure you want to permanently delete ', strong, '? This action cannot be undone.');
            }
            if (modal) {
                modal.classList.add('show');
                modal.setAttribute('aria-hidden', 'false');
            }
        });
    });

    function closeModal() {
        if (modal) {
            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');
        }
        activeDeleteForm = null;
    }

    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    }
    if (confirmBtn) {
        confirmBtn.addEventListener('click', () => {
            if (activeDeleteForm) activeDeleteForm.submit();
        });
    }

    // 2. Live Remaining Budget & Utilization Preview on Create / Edit Forms
    const budgetInput = document.getElementById('allocated_budget');
    const expenseInput = document.getElementById('actual_expense');
    const balanceOutput = document.getElementById('live_balance');
    const utilOutput = document.getElementById('live_utilization');

    function updateBudgetPreview() {
        if (!budgetInput || !expenseInput || !balanceOutput) return;
        const budget = parseFloat(budgetInput.value) || 0;
        const expense = parseFloat(expenseInput.value) || 0;
        const remaining = budget - expense;
        const pct = budget > 0 ? ((expense / budget) * 100).toFixed(1) : '0.0';

        balanceOutput.textContent = '₱' + remaining.toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        if (utilOutput) {
            utilOutput.textContent = `(${pct}% of budget spent)`;
        }

        if (remaining < 0) {
            balanceOutput.style.color = '#dc2626';
            balanceOutput.textContent += ' — Over Budget!';
        } else {
            balanceOutput.style.color = '#065f46';
        }
    }

    if (budgetInput && expenseInput) {
        budgetInput.addEventListener('input', updateBudgetPreview);
        expenseInput.addEventListener('input', updateBudgetPreview);
        updateBudgetPreview();
    }
});
