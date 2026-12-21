
<style>
    .usage-card {
        background: #fff;
        border: 1px solid #e7ece8;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 8px 28px rgba(20, 50, 35, 0.045);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-group label {
        font-size: 14px;
        font-weight: 650;
        color: #34443a;
    }

    .form-control {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        padding: 13px 14px;
        border: 1px solid #dce5de;
        border-radius: 10px;
        background: #fff;
        color: #26352b;
        font-size: 14px;
        outline: none;
        transition: .2s;
    }

    .form-control:focus {
        border-color: #24834e;
        box-shadow: 0 0 0 3px rgba(36, 131, 78, .10);
    }

    .form-hint {
        color: #87938a;
        font-size: 12px;
    }

    .scan-button {
        border: 1px solid #b9ddc6;
        color: #17683a;
        background: #eff8f1;
        border-radius: 10px;
        padding: 12px 16px;
        font-weight: 650;
        cursor: pointer;
        width: fit-content;
    }

    .scan-button:hover {
        background: #e2f2e6;
    }

    .camera-box {
        margin-top: 14px;
        padding: 18px;
        border-radius: 14px;
        background: #f5f8f5;
        border: 1px solid #e1e9e2;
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
        margin-top: 12px;
    }

    .camera-actions button {
        border: 0;
        border-radius: 9px;
        padding: 11px 15px;
        font-weight: 600;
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
        line-height: 1.5;
    }

    .save-button {
        width: 100%;
        border: 0;
        border-radius: 11px;
        padding: 15px;
        background: #176b3b;
        color: white;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .save-button:hover {
        background: #10562e;
        transform: translateY(-1px);
    }

    .field-error {
        color: #c0392b;
        font-size: 12px;
    }

    @media (max-width: 600px) {
        .usage-card {
            padding: 19px;
            border-radius: 14px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .form-group.full {
            grid-column: auto;
        }

        .scan-button {
            width: 100%;
        }

        .camera-box {
            padding: 12px;
        }

        .camera-actions button {
            flex: 1;
        }
    }
</style>

<div class="usage-card">

    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; margin: 0 0 7px; color: #20352a;">
            Record Ingredient Usage
        </h2>

        <p style="margin: 0; color: #819087; font-size: 13px;">
            Enter the ingredient taken by the chef.
        </p>
    </div>

    <form action="{{ route('usage.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label for="chef_id">Chef Name</label>

                <select
                    name="chef_id"
                    id="chef_id"
                    class="form-control"
                    required
                >
                    <option value="">Select a chef</option>

                    @foreach($chefs as $chef)
                        <option
                            value="{{ $chef->id }}"
                            {{ old('chef_id') == $chef->id ? 'selected' : '' }}
                        >
                            {{ $chef->name }}
                        </option>
                    @endforeach
                </select>

                @error('chef_id')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>

                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    class="form-control"
                    step="0.01"
                    min="0.01"
                    placeholder="Enter quantity"
                    value="{{ old('quantity') }}"
                    required
                >

                @error('quantity')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full">
                <label for="ingredientSearch">Find Ingredient</label>

                <input
                    type="text"
                    id="ingredientSearch"
                    class="form-control"
                    placeholder="Search from your ingredient list..."
                    autocomplete="off"
                >

                <span class="form-hint">
                    Search by ingredient name or scan it using your camera.
                </span>
            </div>

            <div class="form-group full">
                <button
                    type="button"
                    id="scanIngredientBtn"
                    class="scan-button"
                >
                    📷 Scan Ingredient
                </button>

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
                        <button
                            type="button"
                            id="captureBtn"
                            class="capture-button"
                        >
                            Capture Ingredient
                        </button>

                        <button
                            type="button"
                            id="closeCameraBtn"
                            class="close-camera-button"
                        >
                            Close Camera
                        </button>
                    </div>

                    <p id="scanStatus" class="scan-status"></p>

                    <canvas id="cameraCanvas" style="display:none;"></canvas>
                </div>
            </div>

            <div class="form-group full">
                <label for="ingredientDropdown">Select Ingredient</label>

                <select
                    name="ingredient_id"
                    id="ingredientDropdown"
                    class="form-control"
                    required
                >
                    <option value="">Choose an ingredient</option>

                    @foreach($ingredients as $ingredient)
                        <option
                            value="{{ $ingredient->id }}"
                            {{ old('ingredient_id') == $ingredient->id ? 'selected' : '' }}
                        >
                            {{ $ingredient->name }}
                        </option>
                    @endforeach
                </select>

                @error('ingredient_id')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full">
                <label for="unit">Measurement Unit</label>

                <select
                    name="unit"
                    id="unit"
                    class="form-control"
                    required
                >
                    <option value="">Select unit</option>
                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                    <option value="g" {{ old('unit') == 'g' ? 'selected' : '' }}>Gram (g)</option>
                    <option value="litre" {{ old('unit') == 'litre' ? 'selected' : '' }}>Litre</option>
                    <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Millilitre (ml)</option>
                </select>

                @error('unit')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group full">
                <button type="submit" class="save-button">
                    Save Ingredient Usage →
                </button>
            </div>

        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Ingredient search
    const searchInput = document.getElementById('ingredientSearch');
    const ingredientDropdown = document.getElementById('ingredientDropdown');

    searchInput.addEventListener('input', function () {

        const searchValue = this.value.toLowerCase().trim();
        const options = ingredientDropdown.options;

        for (let i = 1; i < options.length; i++) {
            const ingredientName = options[i].text.toLowerCase();
            options[i].hidden = !ingredientName.includes(searchValue);
        }

        ingredientDropdown.selectedIndex = 0;
    });

    // Keep search text in sync with selected ingredient
    ingredientDropdown.addEventListener('change', function () {

        const selectedOption = this.options[this.selectedIndex];

        if (this.value) {
            searchInput.value = selectedOption.text.trim();
        }
    });

    // Camera elements
    const scanButton = document.getElementById('scanIngredientBtn');
    const cameraSection = document.getElementById('cameraSection');
    const cameraPreview = document.getElementById('cameraPreview');
    const captureButton = document.getElementById('captureBtn');
    const closeCameraButton = document.getElementById('closeCameraBtn');
    const cameraCanvas = document.getElementById('cameraCanvas');
    const scanStatus = document.getElementById('scanStatus');

    let cameraStream = null;

    // Open camera
    scanButton.addEventListener('click', async function () {

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            scanStatus.textContent = 'Camera is not supported in this browser or connection.';
            cameraSection.style.display = 'block';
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
                'Camera ready. Place one ingredient in front of the camera.';

        } catch (error) {

            scanStatus.textContent =
                'Could not access camera. Please allow camera permission.';

            console.error(error);
        }
    });

    // Capture image and send to Gemini
    captureButton.addEventListener('click', async function () {

        if (!cameraStream || !cameraPreview.videoWidth) {
            scanStatus.textContent = 'Please wait for the camera to become ready.';
            return;
        }

        scanStatus.textContent = 'Identifying ingredient...';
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
            formData.append('image', blob, 'ingredient.jpg');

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
                    throw new Error(result.message || 'Recognition failed.');
                }

                if (result.ingredient_id) {

    ingredientDropdown.value = result.ingredient_id;
    searchInput.value = result.ingredient_name || '';

    scanStatus.textContent =
        'Recognized: ' + result.ingredient_name +
        '. Please verify the selection before saving.';

    Swal.fire({
    icon: 'success',
    title: 'Ingredient Recognized!',
    html: `
        <p style="color:#64748b;">Gemini successfully identified:</p>
        <h3 style="color:#176b3b; margin:15px 0;">
            ${result.ingredient_name}
        </h3>
        <p style="font-size:13px; color:#64748b;">
            Please verify the ingredient selection before saving.
        </p>
    `,
    confirmButtonText: 'Got it!',
    confirmButtonColor: '#176b3b',
    background: '#ffffff',
    allowOutsideClick: false
});
                } else {

    const message = result.message ||
        'Ingredient could not be recognized. Please select it manually.';

    scanStatus.textContent = message;

    Swal.fire({
        icon: 'warning',
        title: 'Ingredient Not Recognized',
        text: message,
        confirmButtonText: 'Select Manually',
        confirmButtonColor: '#176b3b',
        background: '#ffffff',
        allowOutsideClick: false
    }).then(() => {
        document.getElementById('ingredientSearch').focus();
    });
}

            } catch (error) {

                scanStatus.textContent =
                    error.message || 'Something went wrong.';

                console.error(error);

            } finally {
                captureButton.disabled = false;
            }

        }, 'image/jpeg', 0.85);
    });

    // Close camera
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

    window.addEventListener('beforeunload', closeCamera);

});
</script>