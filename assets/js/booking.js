// booking.js - the 4-step booking inquiry form (booking.php)
//
//   Step 1  Trip       choose a destination, then one of its packages
//   Step 2  Dates      choose a departure date, trip type, budget and notes
//   Step 3  Travelers  contact details, group size, senior citizen / PWD answer, price estimate
//   Step 4  Review     check everything, agree to the terms, then send
//
// bookingData comes from booking.php (a small <script> at the bottom of the page). It holds
// every package with its dates, prices and itinerary, plus the security tokens for the form.
//
// Nothing is paid here. The inquiry is saved by back-end/booking_inquiry.php and a
// consultant contacts the customer within 1 to 3 working days.

document.addEventListener('DOMContentLoaded', function () {

    // ========== SETTINGS ==========
    const TOTAL_STEPS = 4;
    const STEP_NAMES = ['Trip', 'Dates', 'Travelers', 'Review'];
    const MAX_TRAVELERS = 99; // the back-end also rejects anything above 99
    const BUDGET_OPTIONS = ['Below ₱20,000', '₱20,000 – ₱40,000', '₱40,000 – ₱70,000', '₱70,000 – ₱100,000',
        '₱100,000 – ₱150,000', '₱150,000 – ₱250,000', 'Above ₱250,000'];
    // Letters, with a space, dash, apostrophe or dot between words ("Juan P. Dela Cruz", "O'Neil", "Ma.Theresa")
    const NAME_PATTERN = /^[\p{L}\p{M}]+(?:(?:\. ?|[ '-])[\p{L}\p{M}]+)*\.?$/u;
    const PRICE_NOTE = 'Prices may vary and may not apply to every date or traveler. ' +
        'Child (0 to 12), senior citizen and PWD discounts depend on the airline and on whether the trip is local or international. ' +
        'Our consultant confirms the final price with you.';

    // ========== WHAT THE CUSTOMER HAS CHOSEN SO FAR ==========
    const booking = {
        destination: bookingData.destination,
        packageId: '',
        departureId: '',
        departureCity: '',
        departDate: '',
        returnDate: '',
        tripType: 'Package Tour',
        budget: '',
        notes: '',
        firstName: '',
        lastName: '',
        email: '',
        phone: '',
        adults: bookingData.adults,
        children: bookingData.children,
        seniorAnswer: '',   // '' = not answered yet, 'no' or 'yes'
        seniorCount: 1,     // only used when seniorAnswer is 'yes'
        rateOption: ''      // chosen price option, for packages with several prices
    };

    let selectedPackage = null;    // the full package object
    let selectedDeparture = null;  // the full departure object
    let searchDate = bookingData.date; // date picked in the home page search ('' if none)
    let cityFilter = '';  // step 2: show only dates from this city ('' = all)
    let monthFilter = ''; // step 2: show only dates in this month, like '2027-01'

    // ========== ELEMENTS ==========
    function byId(id) {
        return document.getElementById(id);
    }

    const packageList = byId('packageList');
    const departureList = byId('departureList');
    const clearDateButton = byId('clearSearchDate');

    // ========== SMALL HELPERS ==========

    // Creates an HTML element, for example createElement('p', 'note', 'Hello')
    function createElement(tag, className, text) {
        const element = document.createElement(tag);
        if (className) {
            element.className = className;
        }
        if (text !== undefined && text !== null) {
            element.textContent = text;
        }
        return element;
    }

    // Creates a Font Awesome icon, for example createIcon('fa-solid fa-plane')
    function createIcon(className) {
        const icon = createElement('i', className);
        icon.setAttribute('aria-hidden', 'true');
        return icon;
    }

    // A span with an icon and text, used for the small facts under each package
    function createFact(iconClass, text) {
        const fact = createElement('span');
        fact.append(createIcon(iconClass), text);
        return fact;
    }

    function toDate(dateText) {
        return new Date(dateText + 'T00:00:00');
    }

    // "2027-01-15" -> "Jan 15, 2027" (or "January 15, 2027" when monthStyle is 'long')
    function formatDate(dateText, monthStyle) {
        if (!dateText) {
            return '';
        }
        return toDate(dateText).toLocaleDateString('en-PH', { month: monthStyle || 'short', day: 'numeric', year: 'numeric' });
    }

    // "Jan 15 – Jan 20, 2027"
    function formatDateRange(departDate, returnDate) {
        if (!departDate) {
            return '';
        }
        if (!returnDate) {
            return formatDate(departDate);
        }

        const start = toDate(departDate);
        const end = toDate(returnDate);
        if (start.getFullYear() !== end.getFullYear()) {
            return formatDate(departDate) + ' – ' + formatDate(returnDate);
        }

        const startText = start.toLocaleDateString('en-PH', { month: 'short', day: 'numeric' });
        const endText = end.toLocaleDateString('en-PH', { month: 'short', day: 'numeric' });
        return startText + ' – ' + endText + ', ' + end.getFullYear();
    }

    // Prices stay in the package's own currency, exactly as on the flyer. Nothing is converted.
    // 1500, 'USD' -> "US$1,500"   and   25000, 'PHP' -> "₱25,000"
    function formatMoney(amount, currency) {
        if (amount === null || amount === undefined || amount === '') {
            return '';
        }
        const rounded = Math.round(Number(amount));
        if (currency === 'USD') {
            return 'US$' + rounded.toLocaleString('en-US');
        }
        return '₱' + rounded.toLocaleString('en-PH');
    }

    // The currency of a package (every price of one package uses the same currency)
    function getCurrency(pkg) {
        if (pkg && pkg.prices) {
            for (let i = 0; i < pkg.prices.length; i++) {
                if (pkg.prices[i].currency) {
                    return pkg.prices[i].currency;
                }
            }
        }
        return 'PHP';
    }

    // Money in the currency of the selected package
    function packageMoney(amount) {
        return formatMoney(amount, getCurrency(selectedPackage));
    }

    // "breakfast" -> "Breakfast"
    function capitalize(text) {
        text = String(text || '').trim();
        if (text === '') {
            return '';
        }
        return text.charAt(0).toUpperCase() + text.slice(1);
    }

    // "2 adults, 1 child"
    function travelersText() {
        let text = booking.adults + (booking.adults > 1 ? ' adults' : ' adult');
        if (booking.children > 0) {
            text += ', ' + booking.children + (booking.children > 1 ? ' children' : ' child');
        }
        return text;
    }

    // "5 days / 4 nights"
    function durationText(pkg) {
        if (!pkg.duration_days) {
            return '';
        }
        let text = pkg.duration_days + (pkg.duration_days > 1 ? ' days' : ' day');
        if (pkg.duration_nights) {
            text += ' / ' + pkg.duration_nights + ' nights';
        }
        return text;
    }

    function totalTravelers() {
        return booking.adults + booking.children;
    }

    // ========== PRICES ==========
    // Every price is PER PERSON.
    // Some packages have real group rates ("20+ pax", "25+ pax" ...): the price per person goes down
    // when the group reaches the next size. A group smaller than every size pays the smallest-group rate.
    // All other packages have no group discount: the same price for every traveler.

    // "20+ pax" -> 20,  "Adult" -> null
    function getGroupSize(price) {
        const match = /(\d+)\s*\+/.exec(price.group_size_label || '');
        if (match) {
            return Number(match[1]);
        }
        return null;
    }

    // Prices of a package that have an amount
    function getPricesWithAmount(pkg) {
        const result = [];
        const prices = pkg.prices || [];
        for (let i = 0; i < prices.length; i++) {
            if (prices[i].amount !== null && prices[i].amount !== undefined) {
                result.push(prices[i]);
            }
        }
        return result;
    }

    // The price with the smallest group size, or null when no price has a group size
    function getSmallestGroupPrice(prices) {
        let best = null;
        for (let i = 0; i < prices.length; i++) {
            const size = getGroupSize(prices[i]);
            if (size !== null && (best === null || size < getGroupSize(best))) {
                best = prices[i];
            }
        }
        return best;
    }

    // The group rate for this many travelers: the biggest group size the group has reached.
    // If the group is too small for every size, the smallest-group rate is used.
    function getGroupPriceFor(prices, travelers) {
        let best = getSmallestGroupPrice(prices);
        for (let i = 0; i < prices.length; i++) {
            const size = getGroupSize(prices[i]);
            if (size !== null && size <= travelers && size > getGroupSize(best)) {
                best = prices[i];
            }
        }
        return best;
    }

    // The next group size up from the current rate (null when the group already has the best rate)
    function getNextGroupPrice(prices, current) {
        let next = null;
        for (let i = 0; i < prices.length; i++) {
            const size = getGroupSize(prices[i]);
            if (size !== null && size > getGroupSize(current) && (next === null || size < getGroupSize(next))) {
                next = prices[i];
            }
        }
        return next;
    }

    // The cheapest price in a list
    function getCheapestPrice(prices) {
        let cheapest = prices[0];
        for (let i = 1; i < prices.length; i++) {
            if (Number(prices[i].amount) < Number(cheapest.amount)) {
                cheapest = prices[i];
            }
        }
        return cheapest;
    }

    // Price shown on each package card in step 1
    function getStartingPrice(pkg) {
        const prices = getPricesWithAmount(pkg);
        if (prices.length === 0) {
            return null;
        }

        const groupPrice = getSmallestGroupPrice(prices);
        if (groupPrice !== null) {
            return { label: 'Price', amount: Number(groupPrice.amount), currency: groupPrice.currency };
        }

        const cheapest = getCheapestPrice(prices);
        return {
            label: prices.length > 1 ? 'From' : 'Price', // "From" when there are other options
            amount: Number(cheapest.amount),
            currency: cheapest.currency
        };
    }

    // The per-person rate used for the estimate.
    // Returns null when the package has no prices yet ("price on request").
    function getRate(pkg) {
        const prices = getPricesWithAmount(pkg);
        if (prices.length === 0) {
            return null;
        }

        // Real group rates: the rate depends on how many people are traveling
        if (getSmallestGroupPrice(prices) !== null) {
            const groupPrice = getGroupPriceFor(prices, totalTravelers());
            return {
                amount: Number(groupPrice.amount),
                options: [],
                groupPrice: groupPrice,
                nextGroupPrice: getNextGroupPrice(prices, groupPrice)
            };
        }

        // No group sizes: the customer can pick one of the price options (cheapest by default)
        let chosen = getCheapestPrice(prices);
        if (booking.rateOption !== '' && prices[Number(booking.rateOption)]) {
            chosen = prices[Number(booking.rateOption)];
        }
        return { amount: Number(chosen.amount), options: prices, chosenIndex: prices.indexOf(chosen) };
    }

    // Departure surcharges: most are per person, some are charged once
    function getSurcharges(departure) {
        let perPerson = 0;
        let once = 0;
        const rules = (departure && departure.surcharges) || [];

        for (let i = 0; i < rules.length; i++) {
            const rule = rules[i];
            if (rule.amount === null || rule.amount === undefined) {
                continue;
            }
            if (!rule.surcharge_basis || /person/i.test(rule.surcharge_basis)) {
                perPerson += Number(rule.amount);
            } else {
                once += Number(rule.amount);
            }
        }
        return { perPerson: perPerson, once: once };
    }

    // Estimated total = (rate + surcharge per person) x travelers + one-time surcharges
    function calculateEstimate() {
        if (!selectedPackage) {
            return null;
        }

        const rate = getRate(selectedPackage);
        if (rate === null) {
            return { onRequest: true };
        }

        const surcharges = getSurcharges(selectedDeparture);
        const travelers = totalTravelers();
        const total = (rate.amount + surcharges.perPerson) * travelers + surcharges.once;

        return { onRequest: false, rate: rate, surcharges: surcharges, travelers: travelers, total: total };
    }

    // ========== MOVING BETWEEN STEPS ==========

    function goToStep(stepNumber) {
        const panels = document.querySelectorAll('.form-panel');
        for (let i = 0; i < panels.length; i++) {
            panels[i].classList.toggle('active', i === stepNumber - 1);
        }

        // The step circles at the top: finished steps get a check mark
        const steps = document.querySelectorAll('.step');
        for (let i = 0; i < steps.length; i++) {
            const circle = steps[i].querySelector('.step__num');
            steps[i].classList.toggle('active', i === stepNumber - 1);
            steps[i].classList.toggle('completed', i < stepNumber - 1);

            if (i === stepNumber - 1) {
                steps[i].setAttribute('aria-current', 'step');
            } else {
                steps[i].removeAttribute('aria-current');
            }

            if (i < stepNumber - 1) {
                circle.replaceChildren(createIcon('fa-solid fa-check'));
            } else {
                circle.textContent = i + 1;
            }
        }

        byId('stepNow').textContent = 'Step ' + stepNumber + ' of ' + TOTAL_STEPS + ': ' + STEP_NAMES[stepNumber - 1];
        byId('progressBar').style.width = (stepNumber / TOTAL_STEPS * 100) + '%';

        if (stepNumber === 2) {
            showDepartures();
        }
        updateSidebar();

        byId('bookingTop').scrollIntoView({ behavior: 'smooth', block: 'start' });
        byId('title' + stepNumber).focus({ preventScroll: true });
    }

    // ========== STEP 1: PACKAGES ==========

    // Price table inside "Itinerary, prices & inclusions"
    function buildPriceTable(pkg) {
        // Normal prices first, then the group rates from the smallest group to the biggest
        const prices = [];
        const groupPrices = [];
        const allPrices = pkg.prices || [];
        for (let i = 0; i < allPrices.length; i++) {
            if (getGroupSize(allPrices[i]) === null) {
                prices.push(allPrices[i]);
            } else {
                groupPrices.push(allPrices[i]);
            }
        }
        groupPrices.sort(function (a, b) {
            return getGroupSize(a) - getGroupSize(b);
        });
        for (let i = 0; i < groupPrices.length; i++) {
            prices.push(groupPrices[i]);
        }

        if (prices.length === 0) {
            return createElement('p', 'fineprint', 'No prices recorded yet. Our consultant will quote you.');
        }

        const table = createElement('table', 'price-table');
        const headRow = table.createTHead().insertRow();
        const headings = ['Rate', 'Per person'];
        for (let i = 0; i < headings.length; i++) {
            const th = createElement('th', '', headings[i]);
            th.scope = 'col';
            headRow.append(th);
        }

        const tableBody = table.createTBody();
        for (let i = 0; i < prices.length; i++) {
            const row = tableBody.insertRow();
            // Group rates are shown by their group size, for example "Group of 20+ pax"
            if (getGroupSize(prices[i]) !== null) {
                row.insertCell().textContent = 'Group of ' + prices[i].group_size_label;
            } else {
                row.insertCell().textContent = prices[i].tier_label || 'Rate';
            }
            row.insertCell().textContent = formatMoney(prices[i].amount, prices[i].currency) || 'On request';
        }

        let note = 'Every price is per person: it is multiplied by the number of travelers, not added on top. ';
        if (groupPrices.length > 0) {
            note += 'Group rates: the price per person goes down when your group reaches the next size. ' +
                'Groups smaller than ' + groupPrices[0].group_size_label + ' pay the ' + groupPrices[0].group_size_label + ' rate. ';
        } else {
            note += 'The price is the same for every traveler; there is no group discount. ';
        }
        note += 'Departure surcharges (if any) are shown with each date. ' + PRICE_NOTE;
        if (getCurrency(pkg) === 'USD') {
            note += ' This package is priced in US dollars, as on the official flyer.';
        }

        const wrap = createElement('div');
        wrap.append(table, createElement('p', 'fineprint', note));
        return wrap;
    }

    // Reads one itinerary row and sorts it into place, activities and meals.
    // The database has meals in 3 different places, so we check all of them.
    function readItineraryDay(day) {
        const MEALS_PREFIX = /^meals?:\s*/i;
        let place = (day.location || '').trim();
        let mealsText = (day.meals || '').trim();
        const activities = [];

        if (MEALS_PREFIX.test(place)) {
            if (mealsText === '') {
                mealsText = place;
            }
            place = '';
        }

        const parts = String(day.activities || '').split(';');
        for (let i = 0; i < parts.length; i++) {
            const part = parts[i].trim();
            if (part === '' || /^highlights$/i.test(part)) {
                continue;
            }
            if (MEALS_PREFIX.test(part)) {
                if (mealsText === '') {
                    mealsText = part;
                }
            } else {
                activities.push(capitalize(part));
            }
        }

        // "Meals: Breakfast + Lunch" -> ["Breakfast", "Lunch"]
        const meals = [];
        const mealParts = mealsText.replace(MEALS_PREFIX, '').split(/\s*(?:\+|,|&|\/|\band\b)\s*/i);
        for (let i = 0; i < mealParts.length; i++) {
            const meal = capitalize(mealParts[i]);
            if (meal !== '' && !/^(none|n\/a|na|-|—)$/i.test(meal)) {
                meals.push(meal);
            }
        }

        return { place: place, meals: meals, activities: activities };
    }

    function buildItinerary(pkg) {
        const days = pkg.itinerary || [];
        if (days.length === 0) {
            return createElement('p', 'fineprint', 'The day-by-day itinerary will be shared by our consultant.');
        }

        const list = createElement('ol', 'timeline');
        for (let i = 0; i < days.length; i++) {
            const day = readItineraryDay(days[i]);
            const item = createElement('li');
            const body = createElement('div');

            item.append(createElement('span', 'day-badge', days[i].day_label || 'Day'));

            if (day.place) {
                body.append(createElement('div', 'day-place', day.place));
            }

            if (day.meals.length > 0) {
                const meals = createElement('div', 'day-meals');
                meals.append(createIcon('fa-solid fa-utensils'), createElement('span', '', day.meals.join(' · ')));
                body.append(meals);
            }

            if (day.activities.length > 0) {
                const activityList = createElement('ul', 'day-things');
                for (let j = 0; j < day.activities.length; j++) {
                    activityList.append(createElement('li', '', day.activities[j]));
                }
                body.append(activityList);
            }

            item.append(body);
            list.append(item);
        }
        return list;
    }

    // One "Included" or "Not included" column. Returns null when there is nothing to show.
    function buildInclusionColumn(title, text, listClass, iconClass) {
        const lines = [];
        const parts = String(text || '').split('\n');
        for (let i = 0; i < parts.length; i++) {
            if (parts[i].trim() !== '') {
                lines.push(parts[i].trim());
            }
        }
        if (lines.length === 0) {
            return null;
        }

        const column = createElement('div');
        column.append(createElement('div', 'inc-title', title));

        const list = createElement('ul', 'inc-list ' + listClass);
        for (let i = 0; i < lines.length; i++) {
            const item = createElement('li');
            item.append(createIcon(iconClass), createElement('span', '', lines[i]));
            list.append(item);
        }
        column.append(list);
        return column;
    }

    function buildInclusions(pkg) {
        const grid = createElement('div', 'inc-grid');
        const included = buildInclusionColumn('Included', pkg.inclusions, 'inc-list--yes', 'fa-solid fa-check');
        const notIncluded = buildInclusionColumn('Not included', pkg.exclusions, 'inc-list--no', 'fa-solid fa-xmark');

        if (included) {
            grid.append(included);
        }
        if (notIncluded) {
            grid.append(notIncluded);
        }

        if (grid.children.length === 0) {
            return createElement('p', 'fineprint', 'Inclusions will be confirmed by our consultant.');
        }
        return grid;
    }

    // A collapsible section. Sections with the same group name close each other when opened.
    function buildCollapsible(groupName, title, content) {
        const details = createElement('details', 'more');
        details.setAttribute('name', groupName);
        details.append(createElement('summary', '', title));

        const body = createElement('div', 'more__body');
        body.append(content);
        details.append(body);
        return details;
    }

    // One package card in step 1
    function buildPackageCard(pkg) {
        const card = createElement('article', 'choice');
        const row = createElement('label', 'choice__row');

        const radio = createElement('input');
        radio.type = 'radio';
        radio.name = 'package_choice';
        radio.value = String(pkg.id);

        // Title and small facts
        const main = createElement('div', 'choice__main');
        main.append(createElement('div', 'choice__title', pkg.name));

        const facts = createElement('div', 'choice__meta');
        if (durationText(pkg)) {
            facts.append(createFact('fa-regular fa-clock', durationText(pkg)));
        }
        if (pkg.airline) {
            facts.append(createFact('fa-solid fa-plane', pkg.airline));
        }
        if (pkg.min_pax) {
            facts.append(createFact('fa-solid fa-users', 'Min. ' + pkg.min_pax + ' travelers'));
        }
        const dateCount = (pkg.departures || []).length;
        facts.append(createFact('fa-regular fa-calendar', dateCount + (dateCount === 1 ? ' date' : ' dates')));
        main.append(facts);

        // Short description (the airline is already shown above, so remove "Airline: ...")
        const description = String(pkg.description || '').replace(/\s*Airline:.*$/i, '').trim();
        if (description !== '') {
            main.append(createElement('p', 'choice__desc', description));
        }
        row.append(radio, main);

        // Price on the right
        const priceTag = createElement('div', 'price-tag');
        const startingPrice = getStartingPrice(pkg);
        if (startingPrice) {
            priceTag.append(
                createElement('small', '', startingPrice.label),
                createElement('strong', '', formatMoney(startingPrice.amount, startingPrice.currency)),
                createElement('small', '', 'per person')
            );
        } else {
            priceTag.append(createElement('small', '', 'Price'), createElement('strong', '', 'On request'));
        }
        row.append(priceTag);
        card.append(row);

        // "Itinerary, prices & inclusions" section
        const more = createElement('details', 'pkg-more');
        more.append(createElement('summary', '', 'Itinerary, prices & inclusions'));

        const moreBody = createElement('div', 'pkg-more__body');
        const groupName = 'pkg-' + pkg.id;
        let itineraryTitle = 'Day-by-day itinerary';
        if (pkg.itinerary && pkg.itinerary.length > 0) {
            itineraryTitle += ' (' + pkg.itinerary.length + ' days)';
        }
        moreBody.append(
            buildCollapsible(groupName, 'Prices by group size', buildPriceTable(pkg)),
            buildCollapsible(groupName, itineraryTitle, buildItinerary(pkg)),
            buildCollapsible(groupName, 'What is included', buildInclusions(pkg))
        );
        more.append(moreBody);
        card.append(more);

        radio.addEventListener('change', function () {
            const cards = packageList.querySelectorAll('.choice');
            for (let i = 0; i < cards.length; i++) {
                cards[i].classList.remove('is-selected');
            }
            card.classList.add('is-selected');
            byId('packageErr').classList.remove('show');
            choosePackage(pkg);
        });

        return card;
    }

    function choosePackage(pkg) {
        booking.packageId = String(pkg.id);
        booking.rateOption = '';
        selectedPackage = pkg;
        clearDeparture();
        cityFilter = '';
        monthFilter = '';

        // Pick a date for the customer only when they searched one, or when there is only one
        const departures = pkg.departures || [];
        let preferred = null;
        for (let i = 0; i < departures.length; i++) {
            if (searchDate && departures[i].depart_date === searchDate) {
                preferred = departures[i];
                break;
            }
        }
        if (preferred === null && departures.length === 1) {
            preferred = departures[0];
        }
        if (preferred !== null) {
            pickDeparture(preferred);
        }

        updateSidebar();
    }

    // Shows the packages of the chosen destination
    function showPackages() {
        packageList.replaceChildren();
        clearDateButton.hidden = true;
        booking.packageId = '';
        selectedPackage = null;
        clearDeparture();
        byId('packageErr').classList.remove('show');

        // Packages for this destination (and for the searched date, if there is one)
        const matching = [];
        for (let i = 0; i < bookingData.packages.length; i++) {
            const pkg = bookingData.packages[i];
            if (pkg.destination !== booking.destination) {
                continue;
            }

            const departures = pkg.departures || [];
            let hasDate = false;
            for (let j = 0; j < departures.length; j++) {
                if (!searchDate || departures[j].depart_date === searchDate) {
                    hasDate = true;
                    break;
                }
            }
            if (hasDate) {
                matching.push(pkg);
            }
        }

        if (!booking.destination || matching.length === 0) {
            let message = 'Choose a destination above to see its packages.';
            if (booking.destination) {
                message = 'No active packages with an available departure match this destination and date.';
            }
            packageList.append(createElement('p', 'catalog-empty', message));
            clearDateButton.hidden = !(searchDate && booking.destination);
            updateSidebar();
            return;
        }

        for (let i = 0; i < matching.length; i++) {
            packageList.append(buildPackageCard(matching[i]));
        }

        // Only one package? Select it right away.
        if (matching.length === 1) {
            packageList.querySelector('input[name="package_choice"]').click();
        }
        updateSidebar();
    }

    function selectDestinationButton(button) {
        const buttons = document.querySelectorAll('.dest-chip');
        for (let i = 0; i < buttons.length; i++) {
            buttons[i].classList.remove('selected');
            buttons[i].setAttribute('aria-pressed', 'false');
        }
        button.classList.add('selected');
        button.setAttribute('aria-pressed', 'true');
    }

    // ========== STEP 2: DEPARTURE DATES ==========

    function clearDeparture() {
        selectedDeparture = null;
        booking.departureId = '';
        booking.departureCity = '';
        booking.departDate = '';
        booking.returnDate = '';
    }

    function pickDeparture(departure) {
        selectedDeparture = departure;
        booking.departureId = String(departure.id);
        booking.departureCity = departure.departure_city || '';
        booking.departDate = departure.depart_date || '';
        booking.returnDate = departure.return_date || '';
        monthFilter = getMonth(departure);
    }

    // "2027-01-15" -> "2027-01"
    function getMonth(departure) {
        return departure.depart_date.slice(0, 7);
    }

    // "2027-01" -> "Jan 2027"
    function monthName(month) {
        return toDate(month + '-01').toLocaleDateString('en-PH', { month: 'short', year: 'numeric' });
    }

    // One departure date card
    function buildDepartureCard(departure) {
        const isSelected = selectedDeparture !== null && selectedDeparture.id === departure.id;
        const card = createElement('div', 'choice dep-card' + (isSelected ? ' is-selected' : ''));
        const row = createElement('label', 'choice__row');

        const radio = createElement('input');
        radio.type = 'radio';
        radio.name = 'departure_choice';
        radio.value = String(departure.id);
        radio.checked = isSelected;

        const main = createElement('div', 'choice__main');
        main.append(createElement('div', 'dep-date', formatDateRange(departure.depart_date, departure.return_date)));

        const facts = createElement('div', 'choice__meta');
        facts.append(createFact('fa-solid fa-plane-departure', 'From ' + (departure.departure_city || 'TBA')));
        const days = departure.duration_days || selectedPackage.duration_days;
        if (days) {
            facts.append(createFact('fa-regular fa-clock', days + ' days'));
        }
        main.append(facts);

        // Surcharges and notes for this date
        const extras = createElement('div', 'dep-extra');
        const rules = departure.surcharges || [];
        for (let i = 0; i < rules.length; i++) {
            const amount = formatMoney(rules[i].amount, rules[i].currency);
            if (amount === '') {
                continue;
            }
            const text = (rules[i].rule_label || 'Surcharge') + ': +' + amount + ' ' + (rules[i].surcharge_basis || 'per person');
            extras.append(createElement('span', 'chip chip--warn', text));
        }

        const note = (departure.surcharge_note || '').trim();
        // Skip notes that only say the flyer was unreadable
        if (note !== '' && !/legible|not recorded/i.test(note)) {
            extras.append(createElement('span', 'chip', note));
        }
        if (extras.children.length > 0) {
            main.append(extras);
        }

        row.append(radio, main);
        card.append(row);

        radio.addEventListener('change', function () {
            pickDeparture(departure);
            byId('departureErr').classList.remove('show');

            const cards = departureList.querySelectorAll('.choice');
            for (let i = 0; i < cards.length; i++) {
                cards[i].classList.remove('is-selected');
            }
            card.classList.add('is-selected');
            updateSidebar();
        });

        return card;
    }

    // A filter button (used for the city and month filters)
    function buildFilterButton(text, isActive, onClick) {
        const button = createElement('button', 'pill' + (isActive ? ' active' : ''), text);
        button.type = 'button';
        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        button.addEventListener('click', onClick);
        return button;
    }

    function showDepartures() {
        const pickedBox = byId('pickedPackage');
        const monthRow = byId('monthRow');
        const cityRow = byId('cityRow');
        const cityButtons = byId('cityPills');

        pickedBox.replaceChildren();
        departureList.replaceChildren();
        monthRow.replaceChildren();
        cityButtons.replaceChildren();

        if (!selectedPackage) {
            return;
        }

        // Summary of the chosen package, with a "Change package" button
        const info = createElement('div');
        let infoText = selectedPackage.destination;
        if (durationText(selectedPackage)) {
            infoText += ' · ' + durationText(selectedPackage);
        }
        info.append(createElement('strong', '', selectedPackage.name), createElement('span', '', infoText));

        const changeButton = createElement('button', 'link-btn', 'Change package');
        changeButton.type = 'button';
        changeButton.addEventListener('click', function () {
            goToStep(1);
        });
        pickedBox.append(info, changeButton);

        const departures = selectedPackage.departures || [];

        // City filter (only when there is more than one city)
        const cities = [];
        for (let i = 0; i < departures.length; i++) {
            const city = departures[i].departure_city;
            if (city && !cities.includes(city)) {
                cities.push(city);
            }
        }

        cityRow.hidden = cities.length < 2;
        if (cities.length > 1) {
            const cityChoices = [''].concat(cities); // '' = All
            for (let i = 0; i < cityChoices.length; i++) {
                const city = cityChoices[i];
                cityButtons.append(buildFilterButton(city || 'All', cityFilter === city, function () {
                    cityFilter = city;
                    monthFilter = '';
                    showDepartures();
                }));
            }
        }

        // Dates from the chosen city
        const cityDates = [];
        for (let i = 0; i < departures.length; i++) {
            if (!cityFilter || departures[i].departure_city === cityFilter) {
                cityDates.push(departures[i]);
            }
        }

        // Month tabs (only when the dates are in more than one month)
        const months = [];
        for (let i = 0; i < cityDates.length; i++) {
            const month = getMonth(cityDates[i]);
            if (!months.includes(month)) {
                months.push(month);
            }
        }
        if (!months.includes(monthFilter)) {
            monthFilter = months.length > 0 ? months[0] : '';
        }

        monthRow.hidden = months.length < 2;
        if (months.length > 1) {
            for (let i = 0; i < months.length; i++) {
                const month = months[i];
                let count = 0;
                for (let j = 0; j < cityDates.length; j++) {
                    if (getMonth(cityDates[j]) === month) {
                        count++;
                    }
                }

                const button = buildFilterButton(monthName(month), month === monthFilter, function () {
                    monthFilter = month;
                    showDepartures();
                });
                button.append(createElement('small', '', '(' + count + ')'));
                monthRow.append(button);
            }
        }

        // The date cards for the chosen month
        let shown = 0;
        for (let i = 0; i < cityDates.length; i++) {
            if (getMonth(cityDates[i]) === monthFilter) {
                departureList.append(buildDepartureCard(cityDates[i]));
                shown++;
            }
        }
        if (shown === 0) {
            departureList.append(createElement('p', 'catalog-empty', 'No departures match this choice.'));
        }
    }

    function fillBudgetOptions() {
        const select = byId('budget');
        select.replaceChildren(new Option('No preference', ''));
        for (let i = 0; i < BUDGET_OPTIONS.length; i++) {
            select.append(new Option(BUDGET_OPTIONS[i], BUDGET_OPTIONS[i]));
        }
    }

    // ========== STEP 3: TRAVELERS ==========

    // Sets up a "−  number  +" counter for adults or children
    function setUpCounter(minusId, plusId, numberId, key, minimum) {
        const minusButton = byId(minusId);
        const plusButton = byId(plusId);
        const numberBox = byId(numberId);

        // Keep the starting value between the minimum and the maximum
        booking[key] = Math.min(Math.max(booking[key], minimum), MAX_TRAVELERS);

        function refresh() {
            numberBox.textContent = booking[key];
            minusButton.disabled = booking[key] <= minimum;
            plusButton.disabled = booking[key] >= MAX_TRAVELERS;
        }

        minusButton.addEventListener('click', function () {
            if (booking[key] > minimum) {
                booking[key]--;
                refresh();
                updateSidebar();
            }
        });

        plusButton.addEventListener('click', function () {
            if (booking[key] < MAX_TRAVELERS) {
                booking[key]++;
                refresh();
                updateSidebar();
            }
        });

        refresh();
    }

    // Senior citizens / PWD: a required Yes or No answer.
    // "Yes" also asks how many (from 1 up to the whole group).
    function getSeniorCount() {
        if (booking.seniorAnswer === 'yes') {
            return booking.seniorCount;
        }
        return 0;
    }

    function seniorText() {
        if (booking.seniorAnswer === 'no') {
            return 'None';
        }
        if (booking.seniorAnswer === 'yes') {
            return booking.seniorCount + (booking.seniorCount === 1 ? ' traveler' : ' travelers');
        }
        return '—';
    }

    function updateSeniorQuestion() {
        const travelers = totalTravelers();

        // The count must be between 1 and the number of travelers
        if (booking.seniorCount < 1) {
            booking.seniorCount = 1;
        }
        if (booking.seniorCount > travelers) {
            booking.seniorCount = travelers;
        }

        byId('seniorVal').textContent = booking.seniorCount;
        byId('seniorDec').disabled = booking.seniorCount <= 1;
        byId('seniorInc').disabled = booking.seniorCount >= travelers;
        byId('seniorCountRow').hidden = booking.seniorAnswer !== 'yes';

        const answerButtons = document.querySelectorAll('#seniorPills .pill');
        for (let i = 0; i < answerButtons.length; i++) {
            const isChosen = answerButtons[i].dataset.val === booking.seniorAnswer;
            answerButtons[i].classList.toggle('active', isChosen);
            answerButtons[i].setAttribute('aria-checked', isChosen ? 'true' : 'false');
        }
    }

    // Marks a field red when its check fails. Returns true when the value is OK.
    function validateInput(inputId, isValid) {
        const input = byId(inputId);
        const ok = isValid(input.value.trim());
        input.closest('.field').classList.toggle('has-error', !ok);
        input.setAttribute('aria-invalid', ok ? 'false' : 'true');
        return ok;
    }

    function isValidName(value) {
        return value !== '' && NAME_PATTERN.test(value);
    }

    function isValidEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    function isValidPhone(value) {
        return /^[0-9+().\s-]{6,30}$/.test(value) && /[0-9]/.test(value);
    }

    // ========== PRICE ESTIMATE AND SIDEBAR ==========

    function addEstimateRow(box, label, value, extraClass) {
        const row = createElement('div', 'est-row' + (extraClass ? ' ' + extraClass : ''));
        row.append(createElement('span', '', label), createElement('span', '', value));
        box.append(row);
    }

    function showEstimate() {
        const box = byId('estimateBody');
        const estimate = calculateEstimate();
        box.replaceChildren();

        if (estimate === null) {
            box.append(createElement('p', 'fineprint', 'Choose a package to see an estimate.'));
            return;
        }
        if (estimate.onRequest) {
            box.append(createElement('p', 'fineprint', 'Price on request. Our consultant will send you a quote.'));
            return;
        }

        // Some packages have several price options; let the customer choose one
        const options = estimate.rate.options;
        if (options.length > 1) {
            const field = createElement('div', 'field');
            const label = createElement('label', '', 'Rate option');
            label.setAttribute('for', 'rateOption');

            const select = createElement('select');
            select.id = 'rateOption';
            for (let i = 0; i < options.length; i++) {
                let text = options[i].tier_label || '';
                if (options[i].group_size_label) {
                    text += (text ? ' · ' : '') + options[i].group_size_label;
                }
                text += ' (' + packageMoney(options[i].amount) + ' per person)';
                select.append(new Option(text, String(i)));
            }
            select.value = String(estimate.rate.chosenIndex);

            select.addEventListener('change', function () {
                booking.rateOption = select.value;
                updateSidebar();
            });

            field.append(label, select);
            box.append(field);
        }

        if (estimate.rate.groupPrice) {
            addEstimateRow(box, 'Rate per person (group of ' + estimate.rate.groupPrice.group_size_label + ')', packageMoney(estimate.rate.amount));
        } else {
            addEstimateRow(box, 'Rate per person', packageMoney(estimate.rate.amount));
        }
        if (estimate.surcharges.perPerson) {
            addEstimateRow(box, 'Departure surcharge per person', '+' + packageMoney(estimate.surcharges.perPerson));
        }
        addEstimateRow(box, 'Travelers', '× ' + estimate.travelers);
        if (estimate.surcharges.once) {
            addEstimateRow(box, 'Other surcharge (once)', '+' + packageMoney(estimate.surcharges.once));
        }
        addEstimateRow(box, 'Estimated total', packageMoney(estimate.total), 'est-total');

        // Tell the customer how many more travelers get the next (lower) group rate
        const next = estimate.rate.nextGroupPrice;
        if (next) {
            const morePeople = getGroupSize(next) - estimate.travelers;
            box.append(createElement('p', 'fineprint', 'Add ' + morePeople + ' more traveler' + (morePeople === 1 ? '' : 's') +
                ' to get the ' + next.group_size_label + ' rate of ' + packageMoney(next.amount) + ' per person.'));
        }

        let note = 'Estimate only: prices may vary with airfare, hotel rates and exchange rates, and may not apply to every date. ' +
            'Child (0 to 12), senior citizen and PWD discounts are not included; they depend on the airline and on whether the trip is local or international. ' +
            'Our consultant confirms the final price with you.';
        if (getCurrency(selectedPackage) === 'USD') {
            note += ' This package is priced in US dollars.';
        }
        box.append(createElement('p', 'fineprint', note));
    }

    // "Your selection" box on the right, plus the estimate in step 3
    function updateSidebar() {
        updateSeniorQuestion();
        showEstimate();

        const estimate = calculateEstimate();
        let estimateText = '—';
        if (estimate && estimate.onRequest) {
            estimateText = 'On request';
        } else if (estimate && estimate.total) {
            estimateText = packageMoney(estimate.total);
        }
        byId('sb-estimate').textContent = estimateText;

        byId('sb-dest').textContent = booking.destination || '—';
        byId('sb-package').textContent = selectedPackage ? selectedPackage.name : '—';

        let dateText = '—';
        if (booking.departDate) {
            dateText = formatDateRange(booking.departDate, booking.returnDate);
            if (booking.departureCity) {
                dateText += ' · ' + booking.departureCity;
            }
        }
        byId('sb-date').textContent = dateText;
        byId('sb-pax').textContent = travelersText();
        byId('sb-type').textContent = booking.tripType;

        // Warn (but still allow) when the group is smaller than the package minimum
        const minimumNote = byId('minPaxNote');
        const minimum = selectedPackage ? selectedPackage.min_pax : 0;
        if (minimum && totalTravelers() < minimum) {
            minimumNote.hidden = false;
            minimumNote.textContent = 'This package lists a minimum of ' + minimum + ' travelers. You can still send your inquiry and our consultant will advise.';
        } else {
            minimumNote.hidden = true;
        }
    }

    // ========== STEP 4: REVIEW AND SEND ==========

    function fillReview() {
        const estimate = calculateEstimate();
        let estimateText = 'To be quoted';
        if (estimate && !estimate.onRequest && estimate.total) {
            estimateText = packageMoney(estimate.total) + ' (estimate, may vary)';
        }

        byId('rv-dest').textContent = booking.destination;
        byId('rv-package').textContent = selectedPackage ? selectedPackage.name : '—';
        byId('rv-dep').textContent = booking.departureCity || '—';
        byId('rv-depDate').textContent = formatDate(booking.departDate, 'long') || '—';
        byId('rv-retDate').textContent = formatDate(booking.returnDate, 'long') || 'N/A';
        byId('rv-tripType').textContent = booking.tripType;
        byId('rv-budget').textContent = booking.budget || 'No preference';
        byId('rv-name').textContent = booking.firstName + ' ' + booking.lastName;
        byId('rv-email').textContent = booking.email;
        byId('rv-phone').textContent = booking.phone;
        byId('rv-group').textContent = travelersText();
        byId('rv-seniors').textContent = seniorText();
        byId('rv-estimate').textContent = estimateText;
    }

    function showSuccessScreen(inquiryId) {
        const panels = document.querySelectorAll('.form-panel');
        for (let i = 0; i < panels.length; i++) {
            panels[i].classList.remove('active');
        }
        document.querySelector('.progress-bar-wrap').style.display = 'none';

        // Reference number like BTT-000042
        byId('refCode').textContent = 'INQUIRY: BTT-' + String(inquiryId).padStart(6, '0');
        byId('successScreen').classList.add('show');

        const steps = document.querySelectorAll('.step');
        for (let i = 0; i < steps.length; i++) {
            steps[i].classList.remove('active');
            steps[i].classList.add('completed');
            steps[i].querySelector('.step__num').replaceChildren(createIcon('fa-solid fa-check'));
        }
        byId('stepNow').textContent = 'All steps complete';
        byId('bookingTop').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    async function sendInquiry() {
        const submitButton = byId('submitBtn');
        const errorBox = byId('submitError');

        if (!byId('agreeConsent').checked) {
            byId('consentErr').classList.add('show');
            return;
        }
        byId('consentErr').classList.remove('show');
        errorBox.classList.remove('show');

        submitButton.disabled = true;
        submitButton.textContent = 'Submitting…';

        const formData = new URLSearchParams();
        formData.append('csrf_token', bookingData.csrf);           // proves the form came from our page
        formData.append('request_token', bookingData.request_token); // stops double submissions
        formData.append('package_id', booking.packageId);
        formData.append('departure_id', booking.departureId);
        formData.append('first_name', booking.firstName);
        formData.append('last_name', booking.lastName);
        formData.append('email', booking.email);
        formData.append('phone', booking.phone);
        formData.append('adults', String(booking.adults));
        formData.append('children', String(booking.children));
        formData.append('seniors_pwd', String(getSeniorCount()));
        formData.append('trip_type', booking.tripType);
        formData.append('budget_range', booking.budget);
        formData.append('special_requests', booking.notes);
        formData.append('consent', '1');

        try {
            const response = await fetch('../back-end/booking_inquiry.php', { method: 'POST', body: formData });

            let result;
            try {
                result = await response.json();
            } catch (error) {
                throw new Error('The server returned an unreadable response. Please refresh the page and try again.');
            }

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'We could not submit your inquiry. Please try again.');
            }

            showSuccessScreen(result.inquiry_id);
        } catch (error) {
            // A TypeError here means fetch() could not reach the server at all
            if (error instanceof TypeError) {
                errorBox.textContent = 'We could not send your inquiry. Check your internet connection and try again, or call us on +63 942 269 9852.';
            } else {
                errorBox.textContent = error.message;
            }
            errorBox.classList.add('show');
        } finally {
            submitButton.disabled = false;
            submitButton.replaceChildren(createIcon('fa-solid fa-paper-plane'), document.createTextNode(' Submit booking'));
        }
    }

    // ========== EVENT LISTENERS ==========

    // Step 1: destination buttons
    const destinationButtons = document.querySelectorAll('.dest-chip');
    for (let i = 0; i < destinationButtons.length; i++) {
        destinationButtons[i].addEventListener('click', function () {
            if (booking.destination !== this.dataset.val) {
                searchDate = ''; // a different destination: forget the searched date
            }
            selectDestinationButton(this);
            booking.destination = this.dataset.val;
            byId('destErr').classList.remove('show');
            showPackages();
        });
    }

    // Clicking anywhere on a package card selects it (except on links and the details section)
    packageList.addEventListener('click', function (event) {
        const card = event.target.closest('.choice');
        if (!card || event.target.closest('label, input, details, summary, a, button')) {
            return;
        }
        card.querySelector('input[type=radio]').click();
    });

    clearDateButton.addEventListener('click', function () {
        searchDate = '';
        showPackages();
    });

    byId('next1').addEventListener('click', function () {
        if (!booking.destination) {
            byId('destErr').classList.add('show');
        } else if (!booking.packageId) {
            byId('packageErr').classList.add('show');
        } else {
            goToStep(2);
        }
    });

    // Step 2
    const tripTypeButtons = document.querySelectorAll('#tripTypePills .pill');
    for (let i = 0; i < tripTypeButtons.length; i++) {
        tripTypeButtons[i].addEventListener('click', function () {
            for (let j = 0; j < tripTypeButtons.length; j++) {
                tripTypeButtons[j].classList.remove('active');
                tripTypeButtons[j].setAttribute('aria-pressed', 'false');
            }
            this.classList.add('active');
            this.setAttribute('aria-pressed', 'true');
            booking.tripType = this.dataset.val;
            updateSidebar();
        });
    }

    byId('budget').addEventListener('change', function () {
        booking.budget = this.value;
    });

    byId('notes').addEventListener('input', function () {
        booking.notes = this.value;
    });

    byId('back2').addEventListener('click', function () {
        goToStep(1);
    });

    byId('next2').addEventListener('click', function () {
        if (!booking.departureId) {
            byId('departureErr').classList.add('show');
            return;
        }
        booking.budget = byId('budget').value;
        booking.notes = byId('notes').value;
        goToStep(3);
    });

    // Step 3: names may only contain letters, spaces, dots, dashes and apostrophes
    const nameInputs = [byId('firstName'), byId('lastName')];
    for (let i = 0; i < nameInputs.length; i++) {
        nameInputs[i].addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\p{M}\s.'-]/gu, '');
        });
    }

    setUpCounter('adultDec', 'adultInc', 'adultVal', 'adults', 1);
    setUpCounter('childDec', 'childInc', 'childVal', 'children', 0);

    const seniorButtons = document.querySelectorAll('#seniorPills .pill');
    for (let i = 0; i < seniorButtons.length; i++) {
        seniorButtons[i].addEventListener('click', function () {
            booking.seniorAnswer = this.dataset.val;
            byId('seniorErr').classList.remove('show');
            updateSeniorQuestion();
        });
    }

    byId('seniorDec').addEventListener('click', function () {
        booking.seniorCount--;
        updateSeniorQuestion();
    });

    byId('seniorInc').addEventListener('click', function () {
        booking.seniorCount++;
        updateSeniorQuestion();
    });

    byId('back3').addEventListener('click', function () {
        goToStep(2);
    });

    byId('next3').addEventListener('click', function () {
        const firstNameOk = validateInput('firstName', isValidName);
        const lastNameOk = validateInput('lastName', isValidName);
        const emailOk = validateInput('email', isValidEmail);
        const phoneOk = validateInput('phone', isValidPhone);
        const seniorAnswered = booking.seniorAnswer === 'no' || booking.seniorAnswer === 'yes';

        byId('seniorErr').classList.toggle('show', !seniorAnswered);

        if (!firstNameOk || !lastNameOk || !emailOk || !phoneOk) {
            document.querySelector('#panel3 .has-error input').focus();
            return;
        }
        if (!seniorAnswered) {
            document.querySelector('#seniorPills .pill').focus();
            byId('seniorBlock').scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        booking.firstName = byId('firstName').value.trim();
        booking.lastName = byId('lastName').value.trim();
        booking.email = byId('email').value.trim();
        booking.phone = byId('phone').value.trim();

        fillReview();
        goToStep(4);
    });

    // Step 4
    byId('back4').addEventListener('click', function () {
        goToStep(3);
    });

    // "Edit" buttons in the review go back to a step
    const editButtons = document.querySelectorAll('[data-goto]');
    for (let i = 0; i < editButtons.length; i++) {
        editButtons[i].addEventListener('click', function () {
            goToStep(Number(this.dataset.goto));
        });
    }

    byId('submitBtn').addEventListener('click', sendInquiry);

    // ========== START ==========

    // Logged-in customers: fill in their details for them
    if (bookingData.user) {
        const nameParts = (bookingData.user.full_name || '').trim().split(/\s+/);
        let lastName = '';
        if (nameParts.length > 1) {
            lastName = nameParts.pop(); // the last word is the last name
        }
        byId('firstName').value = nameParts.join(' ');
        byId('lastName').value = lastName;
        byId('email').value = bookingData.user.email || '';
        byId('phone').value = bookingData.user.phone || '';
    }

    // Came from the home page search? Select that destination.
    for (let i = 0; i < destinationButtons.length; i++) {
        if (booking.destination && destinationButtons[i].dataset.val === booking.destination) {
            selectDestinationButton(destinationButtons[i]);
        }
    }

    fillBudgetOptions();
    showPackages();
    updateSidebar();
});
