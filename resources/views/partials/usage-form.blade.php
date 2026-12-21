<style>
    
.usage-card {
    background: #ffffff;
    border: 1px solid #e8ede8;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 12px 35px rgba(27, 61, 39, .055);
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 21px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 9px;
    min-width: 0;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 13px;
    font-weight: 750;
    color: #34483a;
}

.form-control {
    width: 100%;
    min-width: 0;
    padding: 14px 15px;
    border: 1px solid #dce6dd;
    border-radius: 11px;
    background: #fbfdfb;
    color: #26372c;
    font-size: 14px;
    outline: none;
    transition: .2s;
}

.form-control:focus {
    border-color: #25804a;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(37, 128, 74, .09);
}

.form-hint {
    color: #89968d;
    font-size: 12px;
    line-height: 1.5;
}

.scan-button, .add-button {
    border: 1px solid #b8ddc5;
    color: #17683a;
    background: #edf7ef;
    border-radius: 11px;
    padding: 14px 18px;
    font-weight: 750;
    font-size: 13px;
    cursor: pointer;
    transition: .2s;
}

.scan-button:hover, .add-button:hover {
    background: #dff0e3;
    transform: translateY(-1px);
}

.camera-box {
    margin-top: 15px;
    padding: 20px;
    border-radius: 15px;
    background: #f5f9f5;
    border: 1px solid #e0eae1;
}

.camera-video {
    display: block;
    width: 100%;
    max-width: 500px;
    max-height: 350px;
    object-fit: cover;
    border-radius: 12px;
    background: #17251c;
}

.camera-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 13px;
}

.camera-actions button {
    border: 0;
    border-radius: 10px;
    padding: 12px 16px;
    font-weight: 700;
    cursor: pointer;
}

.capture-button {
    background: #176b3b;
    color: white;
}

.close-camera-button {
    background: #e8eeea;
    color: #34443a;
}

.scan-status {
    color: #526459;
    font-size: 13px;
    margin-bottom: 0;
    line-height: 1.6;
}

.ingredients-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}

.ingredient-count {
    color: #176b3b;
    background: #eaf6ed;
    border-radius: 30px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 750;
}

.ingredient-row {
    border: 1px solid #e2eae3;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 13px;
    background: #fcfdfc;
    transition: .2s;
}

.ingredient-row:hover {
    border-color: #c5dccb;
}

.ingredient-row-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 12px;
    align-items: end;
}

.row-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
}

.row-field label {
    font-size: 12px;
    font-weight: 700;
    color: #526459;
}

.remove-button {
    border: 1px solid #f0d0ce;
    color: #b83232;
    background: #fff5f4;
    border-radius: 10px;
    padding: 13px;
    cursor: pointer;
    font-weight: 700;
    transition: .2s;
}

.remove-button:hover {
    background: #ffe9e7;
}

.empty-ingredients {
    text-align: center;
    color: #87938a;
    border: 1px dashed #cbd8ce;
    border-radius: 13px;
    padding: 30px 15px;
    font-size: 13px;
    line-height: 1.8;
    background: #fbfdfb;
}

.save-button {
    width: 100%;
    border: 0;
    border-radius: 12px;
    padding: 16px;
    background: #176b3b;
    color: white;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
    box-shadow: 0 5px 14px rgba(23, 107, 59, .14);
}

.save-button:hover {
    background: #10562e;
    transform: translateY(-1px);
}

.save-button:disabled {
    opacity: .6;
    cursor: not-allowed;
    transform: none;
}

.field-error {
    color: #c0392b;
    font-size: 12px;
}

@media (max-width: 700px) {
    .ingredient-row-grid {
        grid-template-columns: 1fr 1fr;
    }

    .ingredient-row-grid .row-field:first-child {
        grid-column: 1 / -1;
    }

    .remove-button {
        width: 100%;
    }
}

@media (max-width: 600px) {
    .usage-card {
        padding: 19px;
        border-radius: 16px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .form-group.full {
        grid-column: auto;
    }

    .scan-button, .add-button {
        width: 100%;
    }

    .camera-box {
        padding: 13px;
    }

    .camera-actions button {
        flex: 1;
    }

    .ingredient-row {
        padding: 13px;
    }
}

</style>

<div class="usage-card">

    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; margin: 0 0 7px; color: #20352a;">
            Record Ingredient Usage
        </h2>

        <p style="margin: 0; color: #819087; font-size: 13px;">
            Scan multiple ingredients together or add them manually.
        </p>
    </div>

    <form id="usageForm" action="{{ route('usage.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <!-- CHEF SELECTION -->
           
@if (!Auth::guard('chef')->check())
    <div class="form-group full">
        <label for="chef_id">Chef Name</label>

        <select name="chef_id" id="chef_id" class="form-control" required>
            <option value="">Select a chef</option>

            @foreach($chefs as $chef)
                <option value="{{ $chef->id }}"
                    {{ old('chef_id') == $chef->id ? 'selected' : '' }}>
                    {{ $chef->name }}
                </option>
            @endforeach
        </select>

        @error('chef_id')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
@endif


            <!-- CAMERA SCANNER -->
            <div class="form-group full">

                <button type="button" id="scanIngredientBtn" class="scan-button">
                    📷 Scan Multiple Ingredients
                </button>

                <span class="form-hint">
                    Take one photo containing multiple ingredients.
                </span>

                <div id="cameraSection" class="camera-box" style="display:none;">

                    <h3 style="margin: 0 0 12px; font-size: 16px;">
                        Ingredient Scanner
                    </h3>

                    <video
                        id="cameraPreview"
                        class="camera-video"
                        autoplay
                        playsinline
                    ></video>

                    <div class="camera-actions">
                        <button type="button" id="captureBtn" class="capture-button">
                            Capture Ingredients
                        </button>

                        <button type="button" id="closeCameraBtn" class="close-camera-button">
                            Close Camera
                        </button>
                    </div>

                    <p id="scanStatus" class="scan-status"></p>

                    <canvas id="cameraCanvas" style="display:none;"></canvas>
                </div>
            </div>

            <!-- MANUAL INGREDIENT SEARCH -->
            <div class="form-group full">
                <label for="ingredientSearch">Add Ingredients Manually</label>

                <input
                    type="text"
                    id="ingredientSearch"
                    class="form-control"
                    placeholder="Search ingredient name..."
                    autocomplete="off"
                >

                <select id="manualIngredientDropdown" class="form-control">
                    <option value="">Choose an ingredient</option>

                    @foreach($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}">
                            {{ $ingredient->name }}
                        </option>
                    @endforeach
                </select>

                <button type="button" id="addIngredientBtn" class="add-button">
                    + Add Ingredient
                </button>

                <span class="form-hint">
                    Use this option to add ingredients missed by the scanner.
                </span>
            </div>

            <!-- SELECT OPTIONS TEMPLATE -->
            <select id="ingredientOptionsTemplate" style="display:none;">
                <option value="">Select ingredient</option>

                @foreach($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}">
                        {{ $ingredient->name }}
                    </option>
                @endforeach
            </select>

            <!-- INGREDIENT ROWS -->
            <div class="form-group full">

                <div class="ingredients-heading">
                    <label style="font-size: 15px; margin: 0;">
                        Ingredients to Save
                    </label>

                    <span id="ingredientCount" class="ingredient-count">
                        0 ingredients
                    </span>
                </div>

                <div id="ingredientsContainer">
                    <div id="emptyIngredients" class="empty-ingredients">
                        No ingredients added yet.<br>
                        Scan a photo or add ingredients manually.
                    </div>
                </div>

                @if($errors->has('ingredients') || $errors->has('ingredients.*.ingredient_id') || $errors->has('ingredients.*.quantity') || $errors->has('ingredients.*.unit'))
                    <span class="field-error">
                        Please check the ingredient details and try again.
                    </span>
                @endif
            </div>

            <!-- SUBMIT -->
            <div class="form-group full">
                <button type="submit" id="saveButton" class="save-button">
                    Save All Ingredient Usage →
                </button>
            </div>

        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const usageForm = document.getElementById('usageForm');

    const searchInput = document.getElementById('ingredientSearch');
    const manualDropdown = document.getElementById('manualIngredientDropdown');
    const addIngredientBtn = document.getElementById('addIngredientBtn');

    const ingredientContainer = document.getElementById('ingredientsContainer');
    const ingredientCount = document.getElementById('ingredientCount');
    const optionsTemplate = document.getElementById('ingredientOptionsTemplate');

    const saveButton = document.getElementById('saveButton');

    let ingredientIndex = 0;

    // Store currently added ingredient IDs to prevent duplicates.
    const addedIngredientIds = new Set();

    // FILTER MANUAL INGREDIENT SEARCH
    searchInput.addEventListener('input', function () {

        const searchValue = this.value.toLowerCase().trim();

        Array.from(manualDropdown.options).forEach(function (option, index) {

            if (index === 0) return;

            option.hidden = !option.text.toLowerCase().includes(searchValue);
        });

        manualDropdown.selectedIndex = 0;
    });


    // CREATE AN INGREDIENT ROW
    function addIngredient(id, name) {

        id = String(id);

        if (addedIngredientIds.has(id)) {

            Swal.fire({
                icon: 'info',
                title: 'Already Added',
                text: name + ' is already in your ingredient list.',
                confirmButtonColor: '#176b3b'
            });

            return false;
        }

        const row = document.createElement('div');

        row.className = 'ingredient-row';

        const grid = document.createElement('div');

        grid.className = 'ingredient-row-grid';

        // INGREDIENT SELECT
        const ingredientField = document.createElement('div');
        ingredientField.className = 'row-field';

        const ingredientLabel = document.createElement('label');
        ingredientLabel.textContent = 'Ingredient';

        const ingredientSelect = document.createElement('select');
        ingredientSelect.className = 'form-control';
        ingredientSelect.required = true;
        ingredientSelect.innerHTML = optionsTemplate.innerHTML;
        ingredientSelect.value = id;

        if (!ingredientSelect.value) {
            return false;
        }

        // QUANTITY INPUT
        const quantityField = document.createElement('div');
        quantityField.className = 'row-field';

        const quantityLabel = document.createElement('label');
        quantityLabel.textContent = 'Quantity';

        const quantityInput = document.createElement('input');
        quantityInput.type = 'number';
        quantityInput.className = 'form-control';
        quantityInput.placeholder = 'Enter quantity';
        quantityInput.min = '0.01';
        quantityInput.step = '0.01';
        quantityInput.required = true;

        // UNIT SELECT
        const unitField = document.createElement('div');
        unitField.className = 'row-field';

        const unitLabel = document.createElement('label');
        unitLabel.textContent = 'Unit';

        const unitSelect = document.createElement('select');
        unitSelect.className = 'form-control';
        unitSelect.required = true;

        const units = [
            ['kg', 'Kilogram (kg)'],
            ['g', 'Gram (g)'],
            ['litre', 'Litre'],
            ['ml', 'Millilitre (ml)']
        ];

        units.forEach(function (unit) {

            const option = document.createElement('option');
            option.value = unit[0];
            option.textContent = unit[1];

            unitSelect.appendChild(option);
        });

        // REMOVE BUTTON
        const removeField = document.createElement('div');
        removeField.className = 'row-field';

        const removeLabel = document.createElement('label');
        removeLabel.textContent = 'Action';

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'remove-button';
        removeButton.textContent = 'Remove';

        removeButton.addEventListener('click', function () {

            addedIngredientIds.delete(ingredientSelect.value);

            row.remove();

            updateIngredientRows();
        });

        // ADD FIELDS TO ROW
        ingredientField.append(ingredientLabel, ingredientSelect);
        quantityField.append(quantityLabel, quantityInput);
        unitField.append(unitLabel, unitSelect);
        removeField.append(removeLabel, removeButton);

        grid.append(
            ingredientField,
            quantityField,
            unitField,
            removeField
        );

        row.appendChild(grid);

        ingredientContainer.appendChild(row);

        addedIngredientIds.add(id);

        updateIngredientRows();

        return true;
    }


    // UPDATE FORM FIELD NAMES AFTER ADDING OR REMOVING ROWS
    function updateIngredientRows() {

        const rows = ingredientContainer.querySelectorAll('.ingredient-row');

        rows.forEach(function (row, index) {

            const fields = row.querySelectorAll('select, input');

            fields[0].name =
                `ingredients[${index}][ingredient_id]`;

            fields[1].name =
                `ingredients[${index}][quantity]`;

            fields[2].name =
                `ingredients[${index}][unit]`;
        });

        ingredientIndex = rows.length;

        ingredientCount.textContent =
            rows.length + (rows.length === 1 ? ' ingredient' : ' ingredients');

        const emptyMessage = document.getElementById('emptyIngredients');

        if (emptyMessage) {
            emptyMessage.style.display = rows.length === 0 ? 'block' : 'none';
        }
    }


    // ADD MANUALLY SELECTED INGREDIENT
    addIngredientBtn.addEventListener('click', function () {

        const selectedId = manualDropdown.value;

        if (!selectedId) {

            Swal.fire({
                icon: 'warning',
                title: 'Select an Ingredient',
                text: 'Please search and select an ingredient first.',
                confirmButtonColor: '#176b3b'
            });

            return;
        }

        const selectedOption =
            manualDropdown.options[manualDropdown.selectedIndex];

        if (addIngredient(selectedId, selectedOption.text.trim())) {

            manualDropdown.selectedIndex = 0;
            searchInput.value = '';

            Array.from(manualDropdown.options).forEach(function (option) {
                option.hidden = false;
            });
        }
    });


    // CAMERA ELEMENTS
    const scanButton = document.getElementById('scanIngredientBtn');
    const cameraSection = document.getElementById('cameraSection');
    const cameraPreview = document.getElementById('cameraPreview');
    const captureButton = document.getElementById('captureBtn');
    const closeCameraButton = document.getElementById('closeCameraBtn');
    const cameraCanvas = document.getElementById('cameraCanvas');
    const scanStatus = document.getElementById('scanStatus');

    let cameraStream = null;


    // OPEN CAMERA
    scanButton.addEventListener('click', async function () {

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {

            cameraSection.style.display = 'block';

            scanStatus.textContent =
                'Camera requires HTTPS or a supported browser connection.';

            return;
        }

        try {

            cameraSection.style.display = 'block';
            scanStatus.textContent = 'Opening camera...';

            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: { ideal: 'environment' }
                },
                audio: false
            });

            cameraPreview.srcObject = cameraStream;

            await cameraPreview.play();

            scanStatus.textContent =
                'Camera ready. Place all ingredients in the camera view.';

        } catch (error) {

            scanStatus.textContent =
                'Could not access camera. Please allow camera permission.';

            console.error(error);
        }
    });


    // CAPTURE AND RECOGNIZE MULTIPLE INGREDIENTS
    captureButton.addEventListener('click', async function () {

        if (!cameraStream || !cameraPreview.videoWidth) {

            scanStatus.textContent =
                'Please wait for the camera to become ready.';

            return;
        }

        scanStatus.textContent =
            'Identifying all visible ingredients...';

        captureButton.disabled = true;

        cameraCanvas.width = cameraPreview.videoWidth;
        cameraCanvas.height = cameraPreview.videoHeight;

        const context = cameraCanvas.getContext('2d');

        context.drawImage(
            cameraPreview,
            0,
            0,
            cameraCanvas.width,
            cameraCanvas.height
        );

        cameraCanvas.toBlob(async function (blob) {

            if (!blob) {

                scanStatus.textContent = 'Could not capture image.';
                captureButton.disabled = false;

                return;
            }

            const formData = new FormData();

            formData.append('image', blob, 'ingredients.jpg');

            try {

                const response = await fetch(
                    "{{ route('ingredient.recognize') }}",
                    {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    }
                );

                const result = await response.json();

                if (!response.ok) {

                    throw new Error(
                        result.message || 'Recognition failed.'
                    );
                }

                if (Array.isArray(result.ingredients) &&
                    result.ingredients.length > 0) {

                    let addedCount = 0;

                    result.ingredients.forEach(function (ingredient) {

                        if (addIngredient(
                            ingredient.ingredient_id,
                            ingredient.ingredient_name
                        )) {
                            addedCount++;
                        }
                    });

                    scanStatus.textContent =
                        addedCount + ' ingredient(s) added. Please enter quantities and verify them.';

                    Swal.fire({
                        icon: 'success',
                        title: 'Ingredients Recognized!',
                        text: addedCount +
                            ' new ingredient(s) added to your list. Please enter their quantities.',
                        confirmButtonText: 'Got it!',
                        confirmButtonColor: '#176b3b',
                        allowOutsideClick: false
                    });

                    if (result.unmatched && result.unmatched.length > 0) {

                        setTimeout(function () {

                            Swal.fire({
                                icon: 'info',
                                title: 'Some Ingredients Need Manual Selection',
                                text: 'Some detected names did not match your database. Please search and add them manually.',
                                confirmButtonColor: '#176b3b'
                            });

                        }, 500);
                    }

                } else {

                    const message = result.message ||
                        'No ingredients were recognized. Please add them manually.';

                    scanStatus.textContent = message;

                    Swal.fire({
                        icon: 'warning',
                        title: 'Ingredients Not Recognized',
                        text: message,
                        confirmButtonText: 'Select Manually',
                        confirmButtonColor: '#176b3b',
                        allowOutsideClick: false
                    }).then(function () {
                        searchInput.focus();
                    });
                }

            } catch (error) {

                scanStatus.textContent =
                    error.message || 'Something went wrong.';

                Swal.fire({
                    icon: 'error',
                    title: 'Recognition Failed',
                    text: error.message || 'Please try again.',
                    confirmButtonColor: '#176b3b'
                });

                console.error(error);

            } finally {

                captureButton.disabled = false;
            }

        }, 'image/jpeg', 0.85);
    });


    // CLOSE CAMERA
    function closeCamera() {

        if (cameraStream) {

            cameraStream.getTracks().forEach(function (track) {
                track.stop();
            });

            cameraStream = null;
        }

        cameraPreview.srcObject = null;
        cameraSection.style.display = 'none';
        scanStatus.textContent = '';
    }

    closeCameraButton.addEventListener('click', closeCamera);


    // PREVENT SUBMITTING AN EMPTY LIST
    usageForm.addEventListener('submit', function (event) {

        const rows =
            ingredientContainer.querySelectorAll('.ingredient-row');

        if (rows.length === 0) {

            event.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'No Ingredients Added',
                text: 'Please scan or manually add at least one ingredient.',
                confirmButtonColor: '#176b3b'
            });

            return;
        }

        saveButton.disabled = true;
        saveButton.textContent = 'Saving Ingredient Records...';
    });


    window.addEventListener('beforeunload', closeCamera);

});
</script>
