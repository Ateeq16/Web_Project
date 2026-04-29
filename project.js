document.addEventListener('DOMContentLoaded', function () {
    let currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;

    function updateAuthState() {
        const authButtons = document.querySelector('.auth-buttons');
        if (currentUser) {
            authButtons.innerHTML = `
                <span class="welcome-user">Welcome, ${currentUser.name}</span>
                <button id="logout-btn" class="btn btn-outline">Logout</button>
            `;
            document.getElementById('logout-btn').addEventListener('click', logout);
        } else {
            authButtons.innerHTML = `
                <button id="login-btn" class="btn btn-outline">Login</button>
                <button id="signup-btn" class="btn btn-primary">Sign Up</button>
            `;
        }
    }

    function login(user) {
        currentUser = user;
        localStorage.setItem('currentUser', JSON.stringify(user));
        updateAuthState();
    }

    function logout() {
        currentUser = null;
        localStorage.removeItem('currentUser');
        updateAuthState();
    }

    function handleBookClass(classType) {
        if (!currentUser) {
            toggleModal('login');
            document.getElementById('login-form').insertAdjacentHTML('beforebegin',
                '<div class="auth-message">Please login to book classes</div>');
            return;
        }
        document.getElementById('booking-class').value = classType;
        toggleModal('booking');
    }

    updateAuthState();

    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    hamburger?.addEventListener('click', function () {
        navLinks.classList.toggle('active');
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
                navLinks.classList.remove('active');
            }
        });
    });

    const modals = {
        login: document.getElementById('login-modal'),
        signup: document.getElementById('signup-modal'),
        booking: document.getElementById('booking-modal'),
        success: document.getElementById('success-modal')
    };

    document.addEventListener('click', function (e) {
        if (e.target.id === 'login-btn' || e.target.closest('#login-btn')) toggleModal('login');
        if (e.target.id === 'signup-btn' || e.target.closest('#signup-btn')) toggleModal('signup');
        if (e.target.id === 'book-now-btn' || e.target.closest('#book-now-btn')) {
            if (!currentUser) {
                toggleModal('login');
                document.getElementById('login-form').insertAdjacentHTML('beforebegin',
                    '<div class="auth-message">Please login to book classes</div>');
                return;
            }
            toggleModal('booking');
        }
    });

    document.querySelectorAll('.book-class-btn').forEach(button => {
        button.addEventListener('click', function () {
            const classType = this.getAttribute('data-class');
            handleBookClass(classType);
        });
    });

    document.querySelectorAll('.view-profile-btn').forEach(button => {
        button.addEventListener('click', function () {
            const trainer = this.getAttribute('data-trainer');
            alert(`Showing profile for trainer: ${trainer}`);
        });
    });

    document.getElementById('show-signup')?.addEventListener('click', function (e) {
        e.preventDefault();
        toggleModal('login', false);
        toggleModal('signup');
    });

    document.getElementById('show-login')?.addEventListener('click', function (e) {
        e.preventDefault();
        toggleModal('signup', false);
        toggleModal('login');
    });

    document.querySelectorAll('.close-modal, .close-success').forEach(button => {
        button.addEventListener('click', function () {
            document.querySelectorAll('.modal').forEach(modal => modal.style.display = 'none');
            document.querySelectorAll('.auth-message').forEach(msg => msg.remove());
        });
    });

    window.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
            document.querySelectorAll('.auth-message').forEach(msg => msg.remove());
        }
    });

    function toggleModal(modalName, show = true) {
        Object.values(modals).forEach(modal => modal.style.display = 'none');
        if (show) modals[modalName].style.display = 'flex';
    }

    // ✅ LOGIN
    document.getElementById('login-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const email = document.getElementById('login-email').value.trim();
        const password = document.getElementById('login-password').value;

        fetch('login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ email, password })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                localStorage.setItem('currentUser', JSON.stringify(data.user));
                window.location.href = data.redirect;
            } else {
                alert(data.message || 'Login failed.');
            }
        })
        .catch(err => {
            console.error('Login error:', err);
            alert('Login failed.');
        });
    });

    // ✅ SIGNUP
    document.getElementById('signup-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const name = document.getElementById('signup-name').value.trim();
        const email = document.getElementById('signup-email').value.trim();
        const password = document.getElementById('signup-password').value;
        const confirmPassword = document.getElementById('signup-confirm').value;

        if (password !== confirmPassword) {
            alert("Passwords do not match.");
            return;
        }

        fetch('signup.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ name, email, password })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert("Signup successful. Please wait for admin approval.");
                toggleModal('signup', false);
            } else {
                alert(data.message || "Signup failed.");
            }
        })
        .catch(err => {
            console.error('Signup error:', err);
            alert('Signup error');
        });
    });

    // ✅ BOOKING
    document.getElementById('booking-form')?.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!currentUser) {
            toggleModal('booking', false);
            toggleModal('login');
            return;
        }

        const classType = document.getElementById('booking-class').value;
        const trainer = document.getElementById('booking-trainer').value;
        const date = document.getElementById('booking-date').value;
        const time = document.getElementById('booking-time').value;

        fetch('booking.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                email: currentUser.email,
                class: classType,
                trainer: trainer,
                date: date,
                time: time
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('success-message').textContent =
                    `Your ${classType} class with ${trainer} on ${new Date(date).toDateString()} (${time}) has been successfully booked!`;
                toggleModal('booking', false);
                toggleModal('success');
                this.reset();
            } else {
                alert(data.message || "Booking failed.");
            }
        })
        .catch(err => {
            console.error('Booking error:', err);
            alert('Booking error');
        });
    });

    const scheduleBody = document.getElementById('schedule-body');
    const prevWeekBtn = document.getElementById('prev-week');
    const nextWeekBtn = document.getElementById('next-week');
    const weekDisplay = document.getElementById('week-display');
    let currentWeekOffset = 0;

    function generateScheduleData(weekOffset) {
        const days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        const times = ['6:00 AM', '8:00 AM', '10:00 AM', '12:00 PM', '2:00 PM', '4:00 PM', '6:00 PM', '8:00 PM'];
        const classTypes = ['Weightlifting', 'CrossFit', 'Yoga', 'HIIT'];
        const trainers = ['John', 'Sarah', 'Mike'];

        const today = new Date();
        const startOfWeek = new Date(today);
        const currentDay = today.getDay();
        startOfWeek.setDate(today.getDate() - (currentDay === 0 ? 6 : currentDay - 1) + (weekOffset * 7));
        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 6);

        const options = { month: 'short', day: 'numeric' };
        weekDisplay.textContent =
            `${startOfWeek.toLocaleDateString('en-US', options)} - ${endOfWeek.toLocaleDateString('en-US', options)}`;

        let scheduleHTML = '';
        times.forEach(time => {
            scheduleHTML += `<tr><td>${time}</td>`;
            days.forEach(() => {
                const hasClass = Math.random() > 0.6;
                if (hasClass) {
                    const classType = classTypes[Math.floor(Math.random() * classTypes.length)];
                    const trainer = trainers[Math.floor(Math.random() * trainers.length)];
                    scheduleHTML += `
                        <td>
                            <div class="schedule-class" data-class="${classType}" data-trainer="${trainer}">
                                <strong>${classType}</strong><br>with ${trainer}
                            </div>
                        </td>`;
                } else {
                    scheduleHTML += '<td></td>';
                }
            });
            scheduleHTML += '</tr>';
        });

        scheduleBody.innerHTML = scheduleHTML;

        document.querySelectorAll('.schedule-class').forEach(classElement => {
            classElement.addEventListener('click', function () {
                const classType = this.getAttribute('data-class');
                handleBookClass(classType);
            });
        });
    }

    generateScheduleData(currentWeekOffset);

    prevWeekBtn?.addEventListener('click', () => {
        currentWeekOffset--;
        generateScheduleData(currentWeekOffset);
    });

    nextWeekBtn?.addEventListener('click', () => {
        currentWeekOffset++;
        generateScheduleData(currentWeekOffset);
    });

    const today = new Date().toISOString().split('T')[0];
    document.getElementById('booking-date')?.setAttribute('min', today);
});
