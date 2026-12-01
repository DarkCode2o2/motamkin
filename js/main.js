
const searchToggle = document.getElementById('searchToggle');
const searchDropdown = document.getElementById('searchDropdown');
const searchInput = document.getElementById('globalSearchInput');
const searchResults = document.getElementById('searchResults');
const allResults = document.getElementById('allResults');

const navbarcollaps = document.getElementById('navbarCollapse')
const navbartoggler = document.getElementById('navbartoggler')

function isnavbartoggleclicked() {
    if(navbarcollaps.classList.contains('show')) {
        navbartoggler.classList.add('active')
    }else {
        navbartoggler.classList.remove('active')
    }
}

document.addEventListener('click', (e) => {
    if (!e.target.closest('.navbar-collapse')) {
        navbarCollapse.classList.remove('show');
    }
});

let searchTimer;

searchToggle.addEventListener('click', () => {
    searchDropdown.classList.toggle('active');

    if (searchDropdown.classList.contains('active')) {
        searchInput.focus();
    }
});

// إغلاق القائمة عند الضغط خارجها
document.addEventListener('click', (e) => {
    if (!e.target.closest('.global-search')) {
        searchDropdown.classList.remove('active');
    }
});

// تحديث رابط صفحة النتائج
searchInput.addEventListener('input', () => {

    const query = searchInput.value.trim();

    clearTimeout(searchTimer);

    allResults.href = `/motamkin/search.php?q=${encodeURIComponent(query)}`;

    if (query.length < 2) {
        searchResults.innerHTML =
            '<div class="search-hint">اكتب رقمين على الأقل</div>';
        return;
    }

    searchResults.innerHTML =
        '<div class="search-hint">جاري البحث...</div>';

    searchTimer = setTimeout(() => {
        performSearch(query);
    }, 300);
});

async function performSearch(query) {

    try {

        const response = await fetch(
            `/motamkin/api/search-numbers.php?q=${encodeURIComponent(query)}`
        );

        if (!response.ok) {
            throw new Error('Search request failed');
        }

        const data = await response.json();

        if (!data.success || !data.results.length) {
            searchResults.innerHTML =
                '<div class="search-empty">لم يتم العثور على أرقام</div>';
            return;
        }

        searchResults.replaceChildren();

        console.log(data)

        data.results.forEach(item => {

            const link = document.createElement('a');
            
            link.className = 'search-result';
            link.href = `/motamkin/number.php?id=${encodeURIComponent(item.id)}`;

            const number = document.createElement('span');
            if(item.number_two) {
                number.textContent = item.number + ' - ' + item.number_two;
            }else {
                number.textContent = item.number
            }

            const arrow = document.createElement('span');
            arrow.textContent = '←';

            link.append(number, arrow);
            searchResults.appendChild(link);
        });

    } catch (error) {

        searchResults.innerHTML =
            '<div class="search-empty">تعذر إجراء البحث، حاول مجدداً</div>';
    }
}

// إغلاق البحث بزر Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        searchDropdown.classList.remove('active');
    }
});
