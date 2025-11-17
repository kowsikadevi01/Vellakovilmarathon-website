<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #003366; /* Thick blue background */
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background: #fff; /* White box */
      max-width: 700px;
      width: 100%;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.2);
    }

    h1, h2 {
      text-align: center;
      color: #003366;
    }

    .category-container {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 20px;
      justify-content: center;
    }

    .category {
      padding: 10px 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
      cursor: pointer;
      transition: 0.3s;
    }
    .category:hover {
      background: #f5f5f5;
    }
    .category.selected {
      background-color: #003366;
      color: white;
      border-color: #002244;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input[type="text"], input[type="number"], select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }

    .radio-group {
      display: flex;
      gap: 15px;
    }

    .radio-group label {
      display: flex;
      align-items: center;
    }

    .radio-group input {
      margin-right: 5px;
    }

    button {
      background-color: #003366;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      display: block;
      width: 100%;
    }

    button:hover {
      background-color: #002244;
    }

    a.back-btn {
      padding: 12px 20px;
      background: #999;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      display: inline-block;
      margin-top: 10px;
      text-align: center;
    }
    a.back-btn:hover {
      background: #666;
    }

    .error {
      color: red;
      font-size: 12px;
      margin-top: 5px;
    }

    hr {
      margin: 20px 0;
      border: none;
      border-top: 1px solid #ccc;
    }
    .button-container {
  display: flex;
  justify-content: center; /* keep them centered */
  gap: 15px;               /* space between buttons */
  margin-top: 15px;
}

.back-btn {
  padding: 12px 20px;
  background: #4CAF50;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  display: inline-block;
  text-align: center;
}
.back-btn:hover {
  background: #388E3C;
}

    
    
  </style>
</head>
<body>
  <div class="container">
    <h1>Registration Form</h1>
    <h2>Select Category</h2>

    <div class="category-container">
      <div class="category" data-category="4Km(NT)">4Km(NT)</div>
      <div class="category" data-category="5Km(NT)">5Km(NT)</div>
      <div class="category" data-category="5Km(T)">5Km(T)</div>
      <div class="category" data-category="10Km(T)">10 Km(T)</div>
      <div class="category" data-category="21Km(T)">21Km(T)</div>
    </div>
    <hr>
    
    <form id="registrationForm"  method="POST">
        <!-- Hidden input for category -->
        <input type="hidden" id="categoryInput" name="category" value="">
        
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" required>
            <div class="error" id="nameError"></div>
        </div>
        
        <div class="form-group">
            <label>Gender *</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="gender" value="Male" required>
                    Male
                </label>
                <label>
                    <input type="radio" name="gender" value="Female" required>
                    Female
                </label>
            </div>
            <div class="error" id="genderError"></div>
        </div>
        
        <div class="form-group">
            <label for="age" id="ageLabel">Age (Below 10yrs are not allowed) *</label>
            <input type="number" id="age" name="age" min="1" required>
            <div class="error" id="ageError"></div>
        </div>
        
        <hr>
        
        <div class="form-group">
            <label for="hometown">Home Town *</label>
            <input type="text" id="hometown" name="hometown" required>
            <div class="error" id="hometownError"></div>
        </div>
        
        <div class="form-group">
            <label for="address">Address *</label>
            <input type="text" id="address" name="address" placeholder="street & city" required>
            <div class="error" id="addressError"></div>
        </div>
        
        <div class="form-group">
            <label for="district">District *</label>
            <input type="text" id="district" name="district" required>
            <div class="error" id="districtError"></div>
        </div>
        
        <div class="form-group">
            <label for="pincode">Pin Code *</label>
            <input type="text" id="pincode" name="pincode" required>
            <div class="error" id="pincodeError"></div>
        </div>
        
        <div class="form-group">
            <label for="tshirt">T - Shirt Size *</label>
            <select id="tshirt" name="tshirt" required>
                <option value="">Choose an option</option>
                <option value="5-7 years">5 to 7 years</option>
                <option value="XS">XS</option>
                <option value="S">S</option>
                <option value="M">M</option>
                <option value="L">L</option>
                <option value="XL">XL</option>
                <option value="XXL">XXL</option>
                <option value="XXXL">XXXL</option>
            </select>
            <div class="error" id="tshirtError"></div>
        </div>
<div class="button-container">
  <a href="https://vellakovilmarathon.com" 
     class="back-btn">
      ← Back
  </a>

  <button type="submit">Buy now</button>
</div>

        
    </form>

    <script>
        // Category selection
        const categories = document.querySelectorAll('.category');
        const ageLabel = document.getElementById('ageLabel');
        const categoryInput = document.getElementById('categoryInput');
        let selectedCategory = '';

        categories.forEach(category => {
            category.addEventListener('click', () => {
                // Remove selected class from all categories
                categories.forEach(cat => cat.classList.remove('selected'));
                // Add selected class to clicked category
                category.classList.add('selected');
                selectedCategory = category.getAttribute('data-category');
                categoryInput.value = selectedCategory;
                
                // Update age label based on selected category
                updateAgeLabel();
                // Validate age based on selected category
                validateAgeWithCategory();
            });
        });

        // Age input validation
        document.getElementById('age').addEventListener('input', validateAgeWithCategory);

        // Update age label based on category
        function updateAgeLabel() {
            if (selectedCategory === '4Km(NT)') {
                ageLabel.textContent = 'Age (Below 10yrs are allowed) *';
            } else {
                ageLabel.textContent = 'Age (Below 10yrs are not allowed) *';
            }
        }

        // Age validation based on category
function validateAgeWithCategory() {
    const ageInput = document.getElementById('age');
    const ageError = document.getElementById('ageError');
    const age = parseInt(ageInput.value);

    if (isNaN(age)) return;

    if (selectedCategory === '4Km(NT)') {
        if (age > 10) {
            ageError.textContent = 'For 4Km(NT), only participants 10 years and below are allowed.';
        } else {
            ageError.textContent = '';
        }
    } else if (selectedCategory === '5Km(NT)') {
        if (age < 10) {
            ageError.textContent = 'For 5Km(NT), only participants above 10 years are allowed.';
        } else {
            ageError.textContent = '';
        }
    } else if (selectedCategory) {
        if (age < 10) {
            ageError.textContent = 'For ' + selectedCategory + ', participants below 10 years are not allowed.';
        } else {
            ageError.textContent = '';
        }
    }
}


        // Form validation before submission
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            // Clear previous errors
            clearErrors();
            
            // Validate form
            const isValid = validateForm();
            
            if (!isValid) {
                e.preventDefault(); // Stop form submission if validation fails
                alert('Please fix the errors before submitting.');
            }
            // If valid, form will submit normally to submit.php
        });
        
        // Form validation
        function validateForm() {
            let isValid = true;
            
            // Check if category is selected
            if (!selectedCategory) {
                isValid = false;
                // Show error near categories
                const firstCategory = document.querySelector('.category');
                if (firstCategory) {
                    firstCategory.style.borderColor = 'red';
                }
                alert('Please select a category.');
            }
            
            // Validate name
            const name = document.getElementById('name').value.trim();
            if (!name) {
                document.getElementById('nameError').textContent = 'Name is required.';
                isValid = false;
            }
            
            // Validate gender
            const gender = document.querySelector('input[name="gender"]:checked');
            if (!gender) {
                document.getElementById('genderError').textContent = 'Gender is required.';
                isValid = false;
            }
            
// Validate age
const age = parseInt(document.getElementById('age').value);
if (isNaN(age) || age < 1) {
    document.getElementById('ageError').textContent = 'Please enter a valid age.';
    isValid = false;
} else {
    if (selectedCategory === '4Km(NT)' && age > 10) {
        document.getElementById('ageError').textContent = 'For 4Km(NT), only participants 10 years and below are allowed.';
        isValid = false;
    } else if (selectedCategory === '5Km(NT)' && age >= 10) {
        document.getElementById('ageError').textContent = 'For 5Km(NT), only participants below 10 years are allowed.';
        isValid = false;
    } else if (selectedCategory && selectedCategory !== '4Km(NT)' && selectedCategory !== '5Km(NT)' && age < 10) {
        document.getElementById('ageError').textContent = 'For ' + selectedCategory + ', participants below 10 years are not allowed.';
        isValid = false;
    }
}

            
            // Validate hometown
            const hometown = document.getElementById('hometown').value.trim();
            if (!hometown) {
                document.getElementById('hometownError').textContent = 'Home town is required.';
                isValid = false;
            }
            
            // Validate address
            const address = document.getElementById('address').value.trim();
            if (!address) {
                document.getElementById('addressError').textContent = 'Address is required.';
                isValid = false;
            }
            
            // Validate district
            const district = document.getElementById('district').value.trim();
            if (!district) {
                document.getElementById('districtError').textContent = 'District is required.';
                isValid = false;
            }
            
            // Validate pincode
            const pincode = document.getElementById('pincode').value.trim();
            if (!pincode) {
                document.getElementById('pincodeError').textContent = 'Pin code is required.';
                isValid = false;
            }
            
            // Validate t-shirt size
            const tshirt = document.getElementById('tshirt').value;
            if (!tshirt) {
                document.getElementById('tshirtError').textContent = 'T-shirt size is required.';
                isValid = false;
            }
            
            return isValid;
        }
        
        // Clear error messages
        function clearErrors() {
            const errorElements = document.querySelectorAll('.error');
            errorElements.forEach(element => {
                element.textContent = '';
            });
            
            // Reset category borders
            categories.forEach(cat => {
                cat.style.borderColor = '';
            });
        }
        // Price calculation based on category
function getCategoryPrice(category) {
    const prices = {
        '4Km(NT)': 1,
        '5Km(NT)': 1,
        '5Km(T)': 600,
        '10Km(T)': 700,
        '21Km(T)': 800
    };
    return prices[category] || 0;
}

// Update form submission to redirect to checkout
document.getElementById('registrationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Clear previous errors
    clearErrors();
    
    // Validate form
    const isValid = validateForm();
    
    if (isValid && selectedCategory) {
        // Prepare registration data
        const registrationData = {
            category: selectedCategory,
            name: document.getElementById('name').value.trim(),
            gender: document.querySelector('input[name="gender"]:checked').value,
            age: document.getElementById('age').value,
            hometown: document.getElementById('hometown').value.trim(),
            address: document.getElementById('address').value.trim(),
            district: document.getElementById('district').value.trim(),
            pincode: document.getElementById('pincode').value.trim(),
            tshirt: document.getElementById('tshirt').value,
            price: getCategoryPrice(selectedCategory),
            timestamp: new Date().toISOString()
        };
        
        // Save to localStorage to pass to checkout page
        localStorage.setItem('registrationData', JSON.stringify(registrationData));
        
        // Redirect to checkout page
        window.location.href = 'checkout.php';
    } else {
        alert('Please fix the errors before proceeding.');
    }
});
    </script>
</body>
</html>