// islands.js - "Philippine islands" section on the home page
//
//   - The tabs switch between the island packages (click, or arrow keys / Home / End)
//   - The traveler counter multiplies each package's starting price into a total
//
// All the island boxes are already in the HTML (made by index.php from the database).
// This script only shows one at a time and updates the totals.

document.addEventListener('DOMContentLoaded', function () {

    const section = document.getElementById('islands');
    if (!section) {
        return; // the section is left out when there are no island packages
    }

    // ---------- Elements ----------
    const tabs = section.querySelectorAll('[role="tab"]');
    const panels = section.querySelectorAll('[role="tabpanel"]');
    const minusButton = document.getElementById('guests-dec');
    const plusButton = document.getElementById('guests-inc');
    const guestNumber = document.getElementById('guests-val');

    const MIN_GUESTS = 1;
    const MAX_GUESTS = 20;
    let guests = 1;

    // ---------- Helper functions ----------

    function formatPeso(amount) {
        return '₱' + Math.round(amount).toLocaleString('en-PH');
    }

    // Shows the island at "index" and hides the others
    function selectIsland(index, moveFocus) {
        for (let i = 0; i < tabs.length; i++) {
            const isSelected = (i === index);
            tabs[i].setAttribute('aria-selected', isSelected ? 'true' : 'false');
            tabs[i].tabIndex = isSelected ? 0 : -1;
            panels[i].hidden = !isSelected;
            panels[i].classList.remove('is-entering');
        }

        // Reading offsetWidth makes the browser restart the slide-in animation
        void panels[index].offsetWidth;
        panels[index].classList.add('is-entering');

        if (moveFocus) {
            tabs[index].focus();
        }
        tabs[index].scrollIntoView({ block: 'nearest', inline: 'nearest' });
    }

    // Updates the traveler number and every total price
    function updateTotals(animate) {
        guestNumber.textContent = guests;
        minusButton.disabled = guests <= MIN_GUESTS;
        plusButton.disabled = guests >= MAX_GUESTS;

        for (let i = 0; i < panels.length; i++) {
            const price = Number(panels[i].getAttribute('data-price')) || 0;
            const totalBox = panels[i].querySelector('[data-total]');
            const label = panels[i].querySelector('[data-guests-label]');

            if (label) {
                label.textContent = guests === 1 ? '1 traveller, from' : guests + ' travellers, from';
            }

            if (totalBox) {
                totalBox.textContent = formatPeso(price * guests);

                if (animate) {
                    totalBox.classList.remove('is-bumped');
                    void totalBox.offsetWidth; // restart the small "bump" animation
                    totalBox.classList.add('is-bumped');
                }
            }
        }
    }

    // ---------- Event listeners ----------

    for (let i = 0; i < tabs.length; i++) {
        tabs[i].addEventListener('click', function () {
            selectIsland(i, false);
        });

        // Keyboard: arrows move to the next/previous tab, Home/End jump to the first/last
        tabs[i].addEventListener('keydown', function (event) {
            let next = null;

            if (event.key === 'ArrowRight') {
                next = (i + 1) % tabs.length;
            } else if (event.key === 'ArrowLeft') {
                next = (i - 1 + tabs.length) % tabs.length;
            } else if (event.key === 'Home') {
                next = 0;
            } else if (event.key === 'End') {
                next = tabs.length - 1;
            }

            if (next !== null) {
                event.preventDefault();
                selectIsland(next, true);
            }
        });
    }

    minusButton.addEventListener('click', function () {
        if (guests > MIN_GUESTS) {
            guests--;
            updateTotals(true);
        }
    });

    plusButton.addEventListener('click', function () {
        if (guests < MAX_GUESTS) {
            guests++;
            updateTotals(true);
        }
    });

    updateTotals(false);
});
