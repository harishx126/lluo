document.addEventListener('DOMContentLoaded', () => {   
        // JavaScript to create the ripple effect on click
        const buttons = document.querySelectorAll('._s-b8k1l4'); // Updated selector to the random class

        buttons.forEach(button => {
            button.addEventListener('click', function (e) {
                // Get click coordinates relative to the button
                const rect = this.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                // Create the ripple element
                const ripple = document.createElement('span');
                ripple.classList.add('_r-p9l0e1'); // Use the random ripple class
                
                const diameter = Math.max(this.clientWidth, this.clientHeight);
                const radius = diameter / 2;

                ripple.style.width = ripple.style.height = `${diameter}px`;
                ripple.style.left = `${x - radius}px`;
                ripple.style.top = `${y - radius}px`;
                
                // Change ripple color for Twitter button for better contrast
                if (this.classList.contains('_t-q9r8s7')) { // Check for the random twitter class
                    ripple.style.backgroundColor = 'rgba(255, 255, 255, 0.2)';
                }

                // Clean up previous ripples before adding a new one
                const existingRipple = this.querySelector('._r-p9l0e1');
                if (existingRipple) {
                    existingRipple.remove();
                }

                this.appendChild(ripple);
            });
        });
    });