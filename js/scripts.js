(function(WGR) {
    'use strict';

    // Set variables
    var input = document.querySelector('.js-search-input'),
        products = document.querySelectorAll('.js-product');
 
    // Bind events
    input.addEventListener('input', filterProducts);

    function filterProducts() {
        var filterValue = input.value;

        products.forEach(function(product) {
            var title = product.getAttribute('data-title');
            var color = product.getAttribute('data-color');

            if (title.toLowerCase().includes(filterValue.toLowerCase()) 
                || color.toLowerCase().includes(filterValue.toLowerCase())) {
                product.classList.add('is-visible');
                product.classList.remove('is-hidden');
            } else {
                product.classList.add('is-hidden');
                product.classList.remove('is-visible');
            }
        });
    }

    function example() {
        console.log('Hello world');
    }

    WGR.example = example;
    // Bind modal event
    document.addEventListener('DOMContentLoaded', modal);

    function modal() {
        // Set variables
        var modal = document.getElementsByClassName('modal')[0], 
            btn = document.getElementsByClassName('btn--modal')[0],
            closeBtn = document.getElementsByClassName('close-modal')[0];
        // Open modal
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            modal.style.display = 'block';
        });
        // Close modal
        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }

}(window.WGR = window.WGR || {}));

    
