// تفعيل زر التسجيل بعد التحقق من الحقول
const registerButton = document.getElementById('registerButton');
const inputs = document.querySelectorAll('input');

inputs.forEach(input => {
    input.addEventListener('input', checkFields);
});

function checkFields() {
    const allFieldsFilled = [...inputs].every(input => input.value.trim() !== "");
    registerButton.disabled = !allFieldsFilled;
}

// التنقل بين الحقول  بالاسهم
document.addEventListener('keydown', function(event) {
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        const focusableElements = [...inputs];
        const currentIndex = focusableElements.indexOf(document.activeElement);

        if (event.key === 'ArrowDown' && currentIndex < focusableElements.length - 1) {
            focusableElements[currentIndex + 1].focus();
        } else if (event.key === 'ArrowUp' && currentIndex > 0) {
            focusableElements[currentIndex - 1].focus();
        }
    }
});

// تحديد الكل
function selectAllOptions() {
    document.querySelectorAll('.options input[type="checkbox"]').forEach(checkbox => {
        checkbox.checked = true;
    });
}

// تأثير الفليب كارد
function flipCard(element) {
    element.querySelector('.product-front').style.transform = 'rotateY(180deg)';
    element.querySelector('.product-back').style.transform = 'rotateY(0)';
}

function unflipCard(element) {
    element.querySelector('.product-front').style.transform = 'rotateY(0)';
    element.querySelector('.product-back').style.transform = 'rotateY(180deg)';
}


