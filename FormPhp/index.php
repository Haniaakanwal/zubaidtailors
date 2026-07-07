<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Appointment — Zubaid Tailoring</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/css/intlTelInput.css">
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/js/intlTelInput.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>
<body>

    <div class="shell">
<!-- Identity panel -->
        <aside class="identity">
            <div class="identity-top">
                <img src="Logo.png" alt="Zubaid Tailoring" />
                <p class="identity-eyebrow">Executive Consultation</p>
                <h1>Schedule an Admin Meeting<br><em>for our Royal Clients.</em></h1>
                <p class="lede">
                    Request an exclusive private consultation directly with our administrative lead. 
                    This premium session is dedicated to reviewing bespoke design portfolios, 
                    discussing luxury material selection, and handling master alignments.
                </p>
            </div>

            <div class="stitch-rule"></div>

            <div class="identity-footer">
                <strong>Zubaid Tailoring — Executive Suite</strong>
                Private sessions are reserved exclusively for the allocated hour. 
                Please ensure punctual arrival.
            </div>
        </aside>

        <main class="form-panel">
            <div class="form-wrap">
                <p class="eyebrow">Appointment Request</p>
                <h2>Tell us about your visit</h2>
                <div class="stitch-divider"></div>

                <div id="error-alert" class="alert alert-error" style="display:none;"></div>

                <form id="appointmentForm" novalidate>

                    <div class="honeypot" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="field">
                        <label for="customerName">Customer name<span class="req">*</span></label>
                        <input type="text" id="customerName" name="customerName" placeholder="Enter full name" required>
                    </div>

                    <div class="field">
                        <label for="phone">Phone number<span class="req">*</span></label>
                        <input type="tel" id="phone" required>
                        <input type="hidden" id="full_phone" name="phone">
                        <p id="phone-warning" class="hint" style="display:none;">
                            Please enter a valid phone number.
                        </p>
                    </div>

                    <div class="field field-row">
                      <div>
    <label for="appointmentDate">Date<span class="req">*</span></label>
    <input type="text" id="appointmentDate" name="appointmentDate" placeholder="Select Date" required>
</div>
                        <div>
                            <label for="appointmentTime">Time<span class="req">*</span></label>
                            <select id="appointmentTime" name="appointmentTime" required>
                                <option value="">Select time</option>
                                <option value="10:00 AM">10:00 AM</option>
                                <option value="11:00 AM">11:00 AM</option>
                                <option value="12:00 PM">12:00 PM</option>
                                <option value="1:00 PM">1:00 PM</option>
                                <option value="4:00 PM">4:00 PM</option>
                                <option value="5:00 PM">5:00 PM</option>
                                <option value="6:00 PM">6:00 PM</option>
                                <option value="7:00 PM">7:00 PM</option>
                                <option value="8:00 PM">8:00 PM</option>
                                <option value="9:00 PM">9:00 PM</option>
                                <option value="10:00 PM">10:00 PM</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label for="serviceType">Service type<span class="req">*</span></label>
                        <select id="serviceType" name="serviceType" required>
                            <option value="">Select service type</option>
                            <option value="Stitching">Stitching</option>
                            <option value="Alteration">Alteration</option>
                            <option value="Design">Design</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="note">Note (no. of pieces)</label>
                        <textarea id="note" name="note" placeholder="Additional instructions (optional)"></textarea>
                    </div>

                    <button type="submit" id="submitBtn" class="btn-submit">
                        Confirm appointment
                    </button>
                </form>
            </div>
        </main>

    </div>

    <script>
        const phoneInput = document.getElementById('phone');
        const hiddenPhoneInput = document.getElementById('full_phone');
        const phoneWarning = document.getElementById('phone-warning');
        const form = document.getElementById('appointmentForm');
        const submitBtn = document.getElementById('submitBtn');
        const errorAlert = document.getElementById('error-alert');


        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "ae",
            preferredCountries: ["ae", "pk", "sa", "gb", "us"], 
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/js/utils.js",
        });
    
        phoneInput.addEventListener('change', () => {
            if (phoneInput.value.trim()) {
                phoneWarning.style.display = iti.isValidNumber() ? 'none' : 'block';
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorAlert.style.display = 'none';

      
            if (!iti.isValidNumber()) {
                phoneWarning.style.display = 'block';
                phoneInput.focus();
                return;
            }

            phoneWarning.style.display = 'none';
            submitBtn.disabled = true;
            submitBtn.innerText = "Booking...";

            hiddenPhoneInput.value = iti.getNumber();

            const formData = new FormData(form);

            try {
                const res = await fetch('submit-appointment.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (data.success) {
                    sessionStorage.setItem('zt_appointment', JSON.stringify(data.data || {}));
                    window.location.href = 'confirmation.php';
                } else {
                    errorAlert.innerText = data.error || 'An unexpected error occurred.';
                    errorAlert.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.innerText = "Confirm appointment";
                }
            } catch (err) {
                errorAlert.innerText = 'Network connection error. Try again.';
                errorAlert.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.innerText = "Confirm appointment";
            }
         
      
        });

          flatpickr("#appointmentDate", {
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "D, M j, Y", 
            minDate: "today", 
            disable: [
                function(date) {
          
                    return (date.getDay() === 5);
                }
            ],
            locale: {
                firstDayOfWeek: 0 
            }
        });
    </script>
</body>
</html>