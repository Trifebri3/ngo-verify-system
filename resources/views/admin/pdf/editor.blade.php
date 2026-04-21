<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOTA Signature Lab | Interactive Editor</title>
    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>
    <style>
        body {
            background: #0f172a;
            font-family: 'Inter', system-ui, sans-serif;
            color: white;
            margin: 0;
            overflow-x: hidden;
        }

        /* Master Container */
        .editor-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 60px 20px;
            min-height: 100vh;
        }

        /* Canvas PDF - Menggunakan unit mm murni */
        #pdf-canvas {
            position: relative;
            width: {{ $width }}mm;
            height: {{ $height }}mm;
            background: white;
            box-shadow: 0 25px 70px rgba(0,0,0,0.6);
            overflow: hidden;
            margin-bottom: 50px;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
            pointer-events: none; /* Penting agar tidak mengganggu drag */
        }

        /* Segel/QR yang bisa didrag */
        #drag-seal {
            position: absolute;
            /* CRITICAL: Box-sizing border-box agar border tidak menambah ukuran mm */
            box-sizing: border-box;
            border: 2px solid #bef264;
            background: rgba(190, 242, 100, 0.25);
            backdrop-filter: blur(2px);
            cursor: move;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            touch-action: none;
            transition: border-color 0.2s;
        }

        #drag-seal::after {
            content: 'E-SEAL';
            color: #bef264;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        /* Sidebar Control Panel */
        .sidebar {
            position: fixed;
            left: 25px;
            top: 25px;
            width: 280px;
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(15px);
            padding: 25px;
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            z-index: 9999;
        }

        .sidebar h3 { color: #bef264; margin: 0 0 5px 0; font-size: 16px; }
        .sidebar p { font-size: 11px; opacity: 0.5; margin-bottom: 20px; }

        .control-group { margin-bottom: 20px; }
        .control-group label { display: block; font-size: 10px; font-weight: 800; margin-bottom: 8px; opacity: 0.8; }

        input[type=range] {
            width: 100%;
            accent-color: #bef264;
            background: rgba(255,255,255,0.1);
            border-radius: 5px;
        }

        .data-display {
            background: #000;
            padding: 15px;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            border: 1px solid rgba(190, 242, 100, 0.2);
            margin-top: 15px;
        }

        .data-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .data-row span:last-child { color: #bef264; font-weight: bold; }

        .btn-save {
            position: fixed; bottom: 30px; right: 30px;
            background: #bef264; color: #1a2e05; border: none;
            padding: 20px 45px; border-radius: 100px; font-weight: 900;
            cursor: pointer; box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            transition: 0.3s; z-index: 9999;
            display: flex; align-items: center; gap: 10px;
        }
        .btn-save:hover { transform: translateY(-5px) scale(1.05); background: #d9f99d; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>YOTA SIGNATURE</h3>
    <p>Document Size: {{ $width }}x{{ $height }}mm</p>

    <div class="control-group">
        <label>UKURAN SEGEL (mm)</label>
        <input type="range" id="size-slider" min="20" max="100" step="1" value="{{ $document->qr_size ?? 45 }}">
    </div>

    <div class="data-display">
        <div class="data-row"><span>COORD X</span><span id="val-x">0</span></div>
        <div class="data-row"><span>COORD Y</span><span id="val-y">0</span></div>
        <div class="data-row"><span>SCALE</span><span id="val-s">0</span></div>
    </div>
</div>

<form id="seal-form" action="{{ route('pdf.process', $document->id) }}" method="POST">
    @csrf
    <input type="hidden" name="pos_x" id="input-x">
    <input type="hidden" name="pos_y" id="input-y">
    <input type="hidden" name="qr_size" id="input-s">

    <button type="submit" class="btn-save">
        <span>🔐</span> TERBITKAN SEGEL
    </button>
</form>

<div class="editor-wrapper">
    <div id="pdf-canvas">
        <div id="drag-seal"></div>
        <iframe src="{{ asset('storage/' . $document->original_file_path) }}#toolbar=0&navpanes=0&scrollbar=0&view=FitH"></iframe>
    </div>
</div>

<script>
    // State koordinat & ukuran
    let posX = parseFloat("{{ $document->pos_x ?? 20 }}");
    let posY = parseFloat("{{ $document->pos_y ?? 20 }}");
    let qrSize = parseFloat("{{ $document->qr_size ?? 45 }}");

    const seal = document.getElementById('drag-seal');
    const sizeSlider = document.getElementById('size-slider');

    // Fungsi konversi Rasio MM ke Pixel layar
    function getMmToPxRatio() {
        let div = document.createElement('div');
        div.style.width = '1mm';
        document.body.appendChild(div);
        let ratio = div.getBoundingClientRect().width;
        document.body.removeChild(div);
        return ratio;
    }

    const ratio = getMmToPxRatio();

    function updateUI() {
        // Update visual posisi & ukuran (menggunakan unit mm agar presisi di canvas)
        seal.style.width = qrSize + 'mm';
        seal.style.height = qrSize + 'mm';
        seal.style.left = posX + 'mm';
        seal.style.top = posY + 'mm';

        // Update angka di sidebar
        document.getElementById('val-x').innerText = posX.toFixed(2) + 'mm';
        document.getElementById('val-y').innerText = posY.toFixed(2) + 'mm';
        document.getElementById('val-s').innerText = qrSize + 'mm';

        // Update hidden input untuk dikirim ke backend
        document.getElementById('input-x').value = posX;
        document.getElementById('input-y').value = posY;
        document.getElementById('input-s').value = qrSize;
    }

    // Listener Slider Ukuran
    sizeSlider.addEventListener('input', (e) => {
        qrSize = parseFloat(e.target.value);
        updateUI();
    });

    // Inisialisasi interact.js untuk Drag
    interact('#drag-seal').draggable({
        modifiers: [
            interact.modifiers.restrictRect({
                restriction: '#pdf-canvas',
                endOnly: false
            })
        ],
        listeners: {
            move(event) {
                // Konversi delta pixel pergerakan mouse ke unit mm
                posX += event.dx / ratio;
                posY += event.dy / ratio;
                updateUI();
            }
        }
    });

    // Jalankan UI pertama kali
    updateUI();
</script>

</body>
</html>
