// Dropdown logic for "สถานะ"
const dropdownButton = document.getElementById('dropdown-button');
const dropdownMenu = document.getElementById('dropdown-menu');
let isDropdownOpen = true; // Set to true to open the dropdown by default, false to close it by default

function toggleDropdown() {
    isDropdownOpen = !isDropdownOpen;
    if (isDropdownOpen) {
        dropdownMenu.classList.remove('hidden');
    } else {
        dropdownMenu.classList.add('hidden');
    }
}

toggleDropdown();

dropdownButton.addEventListener('click', toggleDropdown);

window.addEventListener('click', (event) => {
    if (!dropdownButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
        dropdownMenu.classList.add('hidden');
        isDropdownOpen = false;
    }
});

// Dropdown logic for "ลำดับ"
const orderButton = document.getElementById('order-button');
const orderMenu = document.getElementById('order-menu');
let isOrderOpen = true;

function toggleOrder() {
    isOrderOpen = !isOrderOpen;
    if (isOrderOpen) {
        orderMenu.classList.remove('hidden');
    } else {
        orderMenu.classList.add('hidden');
    }
}

toggleOrder();

orderButton.addEventListener('click', toggleOrder);

window.addEventListener('click', (event) => {
    if (!orderButton.contains(event.target) && !orderMenu.contains(event.target)) {
        orderMenu.classList.add('hidden');
        isOrderOpen = false;
    }
});