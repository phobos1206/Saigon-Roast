// Checkout page behaviour. Topics used: DOM selection + manipulation, events, event delegation,
// let/const + arrow functions + template strings (ES6), fetch with async/await (AJAX), JSON.
'use strict';

(() => {
    const box = document.querySelector('#coupon-box');
    if (!box) return;                                       // not on the checkout page

    const input    = document.querySelector('#coupon-code');
    const message  = document.querySelector('#coupon-msg');
    const csrf     = document.querySelector('meta[name="csrf-token"]').content;
    const endpoint = box.dataset.endpoint;                  // value of data-endpoint="..."
    const removeBtn = box.querySelector('[data-action="remove"]');

    const showMessage = (text, ok) => {
        message.textContent = text;
        message.className = ok ? 'ok' : 'error';
    };

    // Write the totals sent by the server into the summary table (the server does all the maths).
    const renderTotals = (t) => {
        document.querySelector('#sum-guest').textContent    = t.guest_subtotal;
        document.querySelector('#sum-coupon').textContent   = t.coupon_discount;
        document.querySelector('#sum-coupon-code').textContent = t.coupon_code || '';
        document.querySelector('#row-coupon').hidden        = !t.has_coupon;
        document.querySelector('#sum-delivery').textContent = t.delivery_fee;
        document.querySelector('#sum-total').textContent    = t.total;
        removeBtn.hidden = !t.has_coupon;
    };

    // AJAX call: send JSON, wait for the answer with await, update the page without reloading.
    async function sendCoupon(action, button) {
        const original = button.textContent;
        button.disabled = true;
        button.textContent = 'Please wait…';                // loading indicator

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ action, code: input.value.trim() }),
            });
            const data = await response.json();

            showMessage(data.message, response.ok && data.ok);
            if (response.ok && data.ok) {
                renderTotals(data.totals);
                if (action === 'remove') input.value = '';
            }
        } catch (error) {
            showMessage('Network error. Please try again.', false);
        } finally {
            button.disabled = false;
            button.textContent = original;
        }
    }

    // Event delegation: ONE listener on the container handles both buttons.
    box.addEventListener('click', (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        if (button.dataset.action === 'apply' && input.value.trim() === '') {
            showMessage('Enter a coupon code first.', false);
            return;
        }
        sendCoupon(button.dataset.action, button);
    });

    // Pressing Enter in the coupon field applies it (it is outside the checkout <form>).
    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            box.querySelector('[data-action="apply"]').click();
        }
    });

    // Stop double submits of the order form.
    const form = document.querySelector('#checkout-form');
    form.addEventListener('submit', () => {
        const submit = document.querySelector('#place-order');
        submit.disabled = true;
        submit.textContent = 'Placing order…';
    });
})();
