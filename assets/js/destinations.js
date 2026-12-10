// destinations.js - everything that moves on the Destinations page
//
//   1. Broken photos are replaced by the company logo
//   2. Photo viewer for the 3 photos at the top (with next / previous buttons)
//   3. "View package" window with the full package details
//   4. Region tabs (All / International / Domestic) and the search box
//   5. Flyer preview window (for featured cards that have no package yet)
//   6. Highlighting the card the visitor searched for on the home page
//
// packageData comes from destinations.php (a small <script> at the bottom of the page).

document.addEventListener('DOMContentLoaded', function () {

    const LOGO = '../assets/images/Bryvelrisse-Logo.png';

    // Remembers where the page was scrolled before a window opened, so we can go back there
    let savedScrollY = 0;

    // ========== SMALL HELPERS ==========

    // Creates an HTML element, for example createElement('p', 'note', 'Hello')
    function createElement(tag, className, text) {
        const element = document.createElement(tag);
        if (className) {
            element.className = className;
        }
        if (text !== undefined) {
            element.textContent = text;
        }
        return element;
    }

    // "breakfast" -> "Breakfast"
    function capitalize(text) {
        text = String(text || '').trim();
        if (text === '') {
            return '';
        }
        return text.charAt(0).toUpperCase() + text.slice(1);
    }

    // "2026-12-05" -> "Dec 5, 2026"
    function formatDate(dateText) {
        const date = new Date(dateText + 'T00:00:00');
        return date.toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    // 1500, 'USD' -> "US$1,500"   and   25000, 'PHP' -> "₱25,000"
    function formatPrice(amount, currency) {
        const rounded = Math.round(amount);
        if (currency === 'USD') {
            return 'US$' + rounded.toLocaleString('en-US');
        }
        return '₱' + rounded.toLocaleString('en-PH');
    }

    // ========== 1. BROKEN PHOTOS ==========

    function useLogoIfBroken(image) {
        function showLogo() {
            image.removeEventListener('error', showLogo);
            image.src = LOGO;
            image.classList.add('is-fallback');
        }

        image.addEventListener('error', showLogo);

        // The photo may have failed before this script ran
        if (image.complete && image.naturalWidth === 0 && image.getAttribute('src') !== '') {
            showLogo();
        }
    }

    const photos = document.querySelectorAll('img[data-fallback-logo]');
    for (let i = 0; i < photos.length; i++) {
        useLogoIfBroken(photos[i]);
    }

    // ========== 2. PHOTO VIEWER (top of the page) ==========

    const photoButtons = document.querySelectorAll('.d2-shot');
    const photoViewer = document.getElementById('d2-lightbox');
    const viewerImage = document.getElementById('d2-lb-img');
    const viewerCaption = document.getElementById('d2-lb-cap');
    let currentPhoto = 0;
    let photoOpener = null; // the button that opened the viewer

    function showPhoto(index) {
        // Go around in a circle: after the last photo comes the first one
        if (index < 0) {
            index = photoButtons.length - 1;
        }
        if (index >= photoButtons.length) {
            index = 0;
        }
        currentPhoto = index;

        const button = photoButtons[index];

        // If the big flyer is missing, show the smaller card photo instead
        viewerImage.onerror = function () {
            viewerImage.onerror = null;
            viewerImage.src = button.dataset.fallback;
        };
        viewerImage.src = button.dataset.full;
        viewerImage.alt = button.dataset.caption;
        viewerCaption.textContent = button.dataset.caption;
    }

    for (let i = 0; i < photoButtons.length; i++) {
        photoButtons[i].addEventListener('click', function () {
            photoOpener = this;
            savedScrollY = window.scrollY;
            showPhoto(i);
            photoViewer.showModal();
            document.getElementById('d2-lb-close').focus({ preventScroll: true });
        });
    }

    document.getElementById('d2-lb-close').addEventListener('click', function () {
        photoViewer.close();
    });

    document.getElementById('d2-lb-prev').addEventListener('click', function () {
        showPhoto(currentPhoto - 1);
    });

    document.getElementById('d2-lb-next').addEventListener('click', function () {
        showPhoto(currentPhoto + 1);
    });

    // Left and right arrow keys also change the photo
    photoViewer.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            showPhoto(currentPhoto - 1);
        } else if (event.key === 'ArrowRight') {
            showPhoto(currentPhoto + 1);
        }
    });

    // Clicking the dark area around the photo closes the viewer
    photoViewer.addEventListener('click', function (event) {
        if (event.target === photoViewer) {
            photoViewer.close();
        }
    });

    photoViewer.addEventListener('close', function () {
        window.scrollTo({ top: savedScrollY, behavior: 'instant' });
        if (photoOpener) {
            photoOpener.focus({ preventScroll: true });
        }
    });

    // ========== 3. "VIEW PACKAGE" WINDOW ==========

    const detailsWindow = document.getElementById('d2-pd');
    const detailsContent = document.getElementById('d2-pd-content');
    const detailsImage = document.getElementById('d2-pd-img');
    const detailsChips = document.getElementById('d2-pd-chips');
    let detailsOpener = null;

    const MEALS_PREFIX = /^meals?:\s*/i;

    // Reads one itinerary row from the database and sorts it into place, activities and meals.
    // The activities are written like "Visit the palace; Lunch; Meals: Breakfast + Lunch".
    function readItineraryDay(row) {
        let place = (row.location || '').trim();
        let mealsText = (row.meals || '').trim();
        const activities = [];

        // Sometimes the meals were typed in the location column
        if (MEALS_PREFIX.test(place)) {
            if (mealsText === '') {
                mealsText = place;
            }
            place = '';
        }

        const parts = String(row.activities || '').split(';');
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
            if (meal !== '' && !/^(none|n\/a|na|-)$/i.test(meal)) {
                meals.push(meal);
            }
        }

        return { place: place, activities: activities, meals: meals };
    }

    // Small labels under the title: region, number of days, number of departure dates
    function buildChips(pkg) {
        detailsChips.replaceChildren();

        const chips = [];
        chips.push([pkg.region === 'international' ? 'International' : 'Domestic', 'fa-solid fa-earth-asia']);

        if (pkg.days) {
            let duration = pkg.days + ' days';
            if (pkg.nights) {
                duration += ' / ' + pkg.nights + ' nights';
            }
            chips.push([duration, 'fa-regular fa-clock']);
        }

        if (pkg.dep_count) {
            const word = pkg.dep_count > 1 ? ' departures' : ' departure';
            chips.push([pkg.dep_count + word, 'fa-regular fa-calendar-check']);
        }

        for (let i = 0; i < chips.length; i++) {
            const chip = createElement('span');
            chip.append(createElement('i', chips[i][1]), document.createTextNode(chips[i][0]));
            detailsChips.append(chip);
        }
    }

    function buildPriceBox(pkg) {
        const box = createElement('div', 'd2-pd__price');

        if (pkg.price) {
            box.append(
                createElement('span', '', 'Estimated price per person'),
                createElement('strong', '', formatPrice(pkg.price, pkg.currency)),
                createElement('small', '', 'Prices may vary with airfare, hotel rates and exchange rates, and may not apply to every date. ' +
                    'Child (0 to 12), senior citizen and PWD discounts depend on the airline and on whether the trip is local or international. ' +
                    'After you send an inquiry, a consultant contacts you within 1 to 3 working days to confirm the final price.')
            );
        } else {
            box.append(createElement('strong', '', 'Price on request'));
        }

        // Packages with real group rates: the bigger the group, the lower the price per person
        if (pkg.group_rate) {
            box.append(createElement('small', 'd2-pd__group',
                'Group rates available: as low as ' + formatPrice(pkg.group_rate.amount, pkg.currency) +
                ' per person for ' + pkg.group_rate.size + '+ travelers. The booking page shows every group rate.'));
        }
        return box;
    }

    function buildTripFacts(pkg) {
        const facts = [['Destination', pkg.alt, 'fa-solid fa-location-dot']];
        if (pkg.airline) {
            facts.push(['Airline', pkg.airline, 'fa-solid fa-plane']);
        }
        if (pkg.cities) {
            facts.push(['Departs from', pkg.cities, 'fa-solid fa-plane-departure']);
        }
        if (pkg.min_pax) {
            facts.push(['Minimum travelers', String(pkg.min_pax), 'fa-solid fa-users']);
        }

        const list = createElement('dl', 'd2-pd__facts');
        for (let i = 0; i < facts.length; i++) {
            const row = createElement('div');
            row.append(createElement('i', facts[i][2]), createElement('dt', '', facts[i][0]), createElement('dd', '', facts[i][1]));
            list.append(row);
        }

        const card = createElement('div', 'd2-pd__card');
        card.append(createElement('h4', '', 'Trip details'), list);
        return card;
    }

    function buildDatesCard(dates) {
        const wrap = createElement('div', 'd2-pd__dates');

        for (let i = 0; i < dates.length; i++) {
            let text = formatDate(dates[i].depart_date);
            if (dates[i].return_date) {
                text += ' – ' + formatDate(dates[i].return_date);
            }

            const date = createElement('span', '', text);
            if (dates[i].departure_city) {
                date.append(createElement('em', '', 'From ' + dates[i].departure_city));
            }
            wrap.append(date);
        }

        const card = createElement('div', 'd2-pd__card');
        card.append(createElement('h4', '', 'Available dates'), wrap);
        return card;
    }

    function buildItinerary(rows) {
        const list = createElement('ol', 'd2-pd__days');

        for (let i = 0; i < rows.length; i++) {
            const day = readItineraryDay(rows[i]);
            const item = createElement('li');
            const body = createElement('div', 'd2-pd__daybody');

            item.append(createElement('span', 'd2-pd__daybadge', rows[i].day_label || 'Day'));

            if (day.place) {
                body.append(createElement('strong', '', day.place));
            }

            if (day.activities.length > 0) {
                const activityList = createElement('ul');
                for (let j = 0; j < day.activities.length; j++) {
                    activityList.append(createElement('li', '', day.activities[j]));
                }
                body.append(activityList);
            }

            if (day.meals.length > 0) {
                body.append(createElement('span', 'd2-pd__meals', 'Meals: ' + day.meals.join(' · ')));
            }

            item.append(body);
            list.append(item);
        }

        return createSection('Day by day', list);
    }

    // A titled block, for example "Included" with a list under it
    function createSection(title, content) {
        const section = createElement('section');
        section.append(createElement('h4', '', title), content);
        return section;
    }

    function createList(items, className) {
        const list = createElement('ul', 'd2-pd__list ' + className);
        for (let i = 0; i < items.length; i++) {
            list.append(createElement('li', '', items[i]));
        }
        return list;
    }

    function openPackageDetails(packageId) {
        const pkg = packageData[packageId];
        if (!pkg) {
            return;
        }
        const full = pkg.full || {};

        // Photo: try the card photo, then the flyer, then the logo
        detailsImage.classList.remove('is-fallback');
        detailsImage.onerror = function () {
            detailsImage.onerror = function () {
                detailsImage.onerror = null;
                detailsImage.src = LOGO;
                detailsImage.classList.add('is-fallback');
            };
            detailsImage.src = pkg.preview_img;
        };
        detailsImage.src = pkg.img;
        detailsImage.alt = pkg.alt + ' photo';

        document.getElementById('d2-pd-title').textContent = pkg.title;
        document.getElementById('d2-pd-book').href = 'booking.php?destination=' + encodeURIComponent(pkg.alt);
        buildChips(pkg);

        // Right column: price, trip facts, dates
        const sideColumn = createElement('aside', 'd2-pd__aside');
        sideColumn.append(buildPriceBox(pkg), buildTripFacts(pkg));
        if (full.dates && full.dates.length > 0) {
            sideColumn.append(buildDatesCard(full.dates));
        }

        // Left column: itinerary, what is and is not included
        const mainColumn = createElement('div', 'd2-pd__main');
        if (full.itinerary && full.itinerary.length > 0) {
            mainColumn.append(buildItinerary(full.itinerary));
        }

        if (full.inclusions.length > 0 || full.exclusions.length > 0) {
            const columns = createElement('div', 'd2-pd__cols');
            if (full.inclusions.length > 0) {
                columns.append(createSection('Included', createList(full.inclusions, 'd2-pd__list--yes')));
            }
            if (full.exclusions.length > 0) {
                columns.append(createSection('Not included', createList(full.exclusions, 'd2-pd__list--no')));
            }
            mainColumn.append(columns);
        }

        if (mainColumn.children.length === 0) {
            mainColumn.append(createElement('p', '', 'Full details for this package are available on request.'));
        }

        const layout = createElement('div', 'd2-pd__layout');
        layout.append(mainColumn, sideColumn);
        detailsContent.replaceChildren(layout);

        detailsWindow.querySelector('.d2-pd__scroll').scrollTop = 0;
        savedScrollY = window.scrollY;
        detailsWindow.showModal();
        document.getElementById('d2-pd-close').focus({ preventScroll: true });
    }

    const packageButtons = document.querySelectorAll('[data-package]');
    for (let i = 0; i < packageButtons.length; i++) {
        packageButtons[i].addEventListener('click', function () {
            detailsOpener = this;
            openPackageDetails(this.dataset.package);
        });
    }

    document.getElementById('d2-pd-close').addEventListener('click', function () {
        detailsWindow.close();
    });

    document.getElementById('d2-pd-back').addEventListener('click', function () {
        detailsWindow.close();
    });

    detailsWindow.addEventListener('click', function (event) {
        if (event.target === detailsWindow) {
            detailsWindow.close();
        }
    });

    detailsWindow.addEventListener('close', function () {
        window.scrollTo({ top: savedScrollY, behavior: 'instant' });
        if (detailsOpener) {
            detailsOpener.focus({ preventScroll: true });
        }
    });

    // ========== 4. REGION TABS AND SEARCH BOX ==========

    const regionTabs = document.querySelectorAll('.d2-tab');
    const packageItems = document.querySelectorAll('#dest-grid .dest-item');
    const searchInput = document.getElementById('d2-search-input');
    const noResultsMessage = document.getElementById('dest-empty');
    let selectedRegion = 'all';

    // Shows only the packages that match the selected tab and the search words
    function filterPackages() {
        const searchWords = searchInput.value.trim().toLowerCase();
        let shownCount = 0;

        for (let i = 0; i < packageItems.length; i++) {
            const item = packageItems[i];
            const regionMatches = selectedRegion === 'all' || item.dataset.region === selectedRegion;
            const searchMatches = searchWords === '' || item.dataset.search.includes(searchWords);

            if (regionMatches && searchMatches) {
                item.hidden = false;
                shownCount++;
            } else {
                item.hidden = true;
            }
        }

        noResultsMessage.classList.toggle('is-visible', shownCount === 0);
    }

    for (let i = 0; i < regionTabs.length; i++) {
        regionTabs[i].addEventListener('click', function () {
            selectedRegion = this.dataset.filter;

            // Mark only the clicked tab as pressed
            for (let j = 0; j < regionTabs.length; j++) {
                regionTabs[j].setAttribute('aria-pressed', regionTabs[j] === this ? 'true' : 'false');
            }
            filterPackages();
        });
    }

    searchInput.addEventListener('input', filterPackages);

    // ========== 5. FLYER PREVIEW WINDOW ==========

    const previewWindow = document.getElementById('destination-preview');
    const previewImage = document.getElementById('destination-preview-image');
    const previewTitle = document.getElementById('destination-preview-title');
    const previewBookLink = previewWindow.querySelector('.modal-preview__book');
    const previewDownloadLink = document.getElementById('destination-preview-download');

    function openFlyerPreview(button) {
        const label = button.dataset.previewAlt || '';
        const destination = button.dataset.destination || label;
        const flyer = button.dataset.previewSrc;

        // File name for the download button, for example "bali-indonesia-package.jpg"
        let fileName = label.toLowerCase().replace(/[^a-z0-9]+/g, '-');
        fileName = fileName.replace(/^-|-$/g, '') + '-package.jpg';

        previewImage.src = flyer;
        previewImage.alt = label;
        previewTitle.textContent = label;
        previewBookLink.href = 'booking.php?destination=' + encodeURIComponent(destination);
        previewDownloadLink.href = flyer;
        previewDownloadLink.download = fileName;

        savedScrollY = window.scrollY;
        previewWindow.classList.add('is-open');
        previewWindow.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        previewWindow.querySelector('.modal-preview__close').focus({ preventScroll: true });
    }

    function closeFlyerPreview() {
        window.scrollTo({ top: savedScrollY, behavior: 'instant' });
        previewWindow.classList.remove('is-open');
        previewWindow.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        previewImage.src = '';
        previewDownloadLink.href = '#';
        previewDownloadLink.removeAttribute('download');
    }

    const flyerButtons = document.querySelectorAll('[data-preview-src]');
    for (let i = 0; i < flyerButtons.length; i++) {
        flyerButtons[i].addEventListener('click', function () {
            openFlyerPreview(this);
        });
    }

    const closeButtons = previewWindow.querySelectorAll('.modal-preview__backdrop, .modal-preview__close');
    for (let i = 0; i < closeButtons.length; i++) {
        closeButtons[i].addEventListener('click', closeFlyerPreview);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && previewWindow.classList.contains('is-open')) {
            closeFlyerPreview();
        }
    });

    // ========== 6. HIGHLIGHT THE SEARCHED DESTINATION ==========
    // The home page search sends visitors here as destinations.php?destination=Japan

    // "Japan - Manila Departure " -> "japan"
    function simplifyName(name) {
        let result = (name || '').trim().toLowerCase();
        result = result.replace(/\s*-\s*(manila|cebu)\s+departure$/i, '');
        result = result.replace(/\s{2,}/g, ' ');
        return result;
    }

    const searched = simplifyName(new URLSearchParams(window.location.search).get('destination'));

    if (searched !== '') {
        const cards = document.querySelectorAll('[data-preview-src], .d2-card[data-package]');
        const matches = [];

        for (let i = 0; i < cards.length; i++) {
            const card = cards[i];
            const image = card.querySelector('img');
            const names = [card.dataset.destination, card.dataset.previewAlt, image ? image.alt : ''];

            for (let j = 0; j < names.length; j++) {
                const name = simplifyName(names[j]);
                // Skip empty names, otherwise every card would match
                if (name !== '' && (name === searched || name.includes(searched) || searched.includes(name))) {
                    matches.push(card);
                    break;
                }
            }
        }

        for (let i = 0; i < matches.length; i++) {
            matches[i].classList.add('search-match');
        }

        // Scroll to the first match once the photos have loaded
        if (matches.length > 0) {
            window.addEventListener('load', function () {
                matches[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                matches[0].focus({ preventScroll: true });
            });
        }
    }
});
