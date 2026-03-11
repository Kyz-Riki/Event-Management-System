<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - <?= esc($ticket['title']) ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Print Settings - Ukuran yang pas */
        @page {
            size: landscape;
            margin: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .download-controls {
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .back-btn {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        .ticket-container {
            width: 750px;
            height: 350px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            position: relative;
            display: flex;
        }

        .ticket-left {
            flex: 2;
            background: linear-gradient(135deg, #1877f2 0%, #42a5f5 100%);
            color: white;
            padding: 30px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .ticket-right {
            flex: 1.2;
            padding: 30px;
            background: white;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Perforasi Effect */
        .ticket-left::after {
            content: '';
            position: absolute;
            right: -10px;
            top: 0;
            bottom: 0;
            width: 20px;
            background: repeating-linear-gradient(
                to bottom,
                transparent 0px,
                transparent 8px,
                white 8px,
                white 16px
            );
        }

        .event-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .event-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .event-category {
            background: rgba(255,255,255,0.2);
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .event-details {
            flex: 1;
        }

        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .detail-item i {
            width: 20px;
            margin-right: 12px;
            font-size: 16px;
        }

        .detail-value {
            font-weight: 600;
        }

        .event-footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.3);
        }

        .participant-info {
            text-align: center;
            margin-bottom: 20px;
        }

        .participant-name {
            font-size: 20px;
            font-weight: 700;
            color: #1877f2;
            margin-bottom: 4px;
        }

        .participant-nim {
            font-size: 14px;
            color: #666;
            font-weight: 600;
        }

        .participant-jurusan {
            font-size: 12px;
            color: #888;
            margin-top: 2px;
        }

        .ticket-id {
            text-align: center;
            padding: 15px 0;
            border-top: 2px dashed #e0e0e0;
            border-bottom: 2px dashed #e0e0e0;
            margin: 20px 0;
        }

        .ticket-id-label {
            font-size: 10px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .ticket-id-value {
            font-size: 14px;
            font-weight: 700;
            color: #1877f2;
            font-family: 'Courier New', monospace;
        }

        .ticket-status {
            text-align: center;
        }

        .status-badge {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .ticket-note {
            margin-top: 15px;
            text-align: center;
            font-size: 11px;
            color: #666;
            line-height: 1.4;
        }

        /* Background Pattern */
        .ticket-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="white" opacity="0.1"/></svg>') repeat;
            background-size: 30px 30px;
            animation: float 20s linear infinite;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(-30px, -30px) rotate(360deg); }
        }

        /* Print Styles - SOLUSI TERBAIK */
        @media print {
            @page {
                size: 297mm 210mm; /* A4 landscape */
                margin: 20mm;
            }
            
            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            html, body {
                width: 100% !important;
                height: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                overflow: hidden !important;
            }
            
            .download-controls {
                display: none !important;
            }
            
            .ticket-container {
                width: 100% !important;
                max-width: 750px !important;
                height: 350px !important;
                margin: 0 auto !important;
                transform: scale(1) !important;
                page-break-inside: avoid !important;
                background: white !important;
                border-radius: 20px !important;
                box-shadow: 0 20px 40px rgba(0,0,0,0.3) !important;
                overflow: hidden !important;
                position: relative !important;
                display: flex !important;
            }
            
            .ticket-left {
                background: linear-gradient(135deg, #1877f2 0%, #42a5f5 100%) !important;
                color: white !important;
            }
            
            .ticket-left::before {
                animation: none !important;
            }
            
            .event-logo {
                background: rgba(255,255,255,0.9) !important;
                color: #1877f2 !important;
            }
            
            .status-badge {
                background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
                color: white !important;
            }
            
            .participant-name {
                color: #1877f2 !important;
            }
            
            .ticket-id-value {
                color: #1877f2 !important;
            }
        }

        /* Responsive */
        @media (max-width: 800px) {
            .download-controls {
                flex-direction: column;
                width: 100%;
            }
            
            .download-btn, .back-btn {
                width: 100%;
                justify-content: center;
            }
            
            .ticket-container {
                width: 95vw;
                height: auto;
                flex-direction: column;
            }
            
            .ticket-left::after {
                display: none;
            }
            
            .ticket-left {
                flex: none;
                height: 200px;
            }
            
            .ticket-right {
                flex: none;
                min-height: 180px;
            }
        }
    </style>
</head>
<body>
    <!-- Download Controls -->
    <div class="download-controls">
        <button onclick="generatePDF()" class="download-btn" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
            <i class="fas fa-file-pdf"></i>
            Generate PDF
        </button>
        
        <a href="<?= site_url('mahasiswa/registrasi/status') ?>" class="download-btn back-btn">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Status
        </a>
    </div>

    <div class="ticket-container" id="ticket">
        <!-- Konten tiket sama seperti sebelumnya -->
        <div class="ticket-left">
            <div class="event-header">
                <h1 class="event-title"><?= esc($ticket['title']) ?></h1>
                <?php if ($ticket['category_name']): ?>
                    <span class="event-category"><?= esc($ticket['category_name']) ?></span>
                <?php endif; ?>
            </div>
            
            <div class="event-details">
                <div class="detail-item">
                    <i class="fas fa-calendar-alt"></i>
                    <div>
                        <div class="detail-value"><?= date('d F Y', strtotime($ticket['start_date'])) ?></div>
                        <div style="font-size: 12px; opacity: 0.8;">
                            <?= date('H:i', strtotime($ticket['start_date'])) ?> - <?= date('H:i', strtotime($ticket['end_date'])) ?> WIB
                        </div>
                    </div>
                </div>
                
                <div class="detail-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="detail-value"><?= esc($ticket['location'] ?: 'Lokasi akan diinformasikan') ?></div>
                </div>
                
                <div class="detail-item">
                    <i class="fas fa-users"></i>
                    <div class="detail-value">Event Management System</div>
                </div>
            </div>
            
            <div class="event-footer">
                <div class="event-logo">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div style="font-size: 11px; opacity: 0.9;">Tiket Digital Resmi</div>
            </div>
        </div>
        
        <div class="ticket-right">
            <div class="participant-info">
                <div class="participant-name"><?= esc($ticket['name']) ?></div>
                <div class="participant-nim">NIM: <?= esc($ticket['nim']) ?></div>
                <div class="participant-jurusan"><?= esc($ticket['jurusan']) ?></div>
            </div>
            
            <div class="ticket-id">
                <div class="ticket-id-label">Ticket ID</div>
                <div class="ticket-id-value">#<?= str_pad($ticket['registration_id'], 6, '0', STR_PAD_LEFT) ?></div>
            </div>
            
            <div class="ticket-status">
                <div class="status-badge">
                    <i class="fas fa-check-circle"></i>
                    VERIFIED
                </div>
                
                <div class="ticket-note">
                    <strong>Penting:</strong><br>
                    • Harap tunjukkan tiket ini saat check-in<br>
                    • Tiket tidak dapat dipindahtangankan<br>
                    • Datang 15 menit sebelum acara dimulai<br>
                    • Simpan tiket ini dengan baik
                </div>
            </div>
        </div>
    </div>

    <!-- Tambahkan library html2canvas dan jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        // Fungsi untuk mengunduh tiket sebagai PDF
        function generatePDF() {
            const controls = document.querySelector('.download-controls');
            controls.style.display = 'none';
            
            // Tambahkan loading indicator
            const ticket = document.getElementById('ticket');
            const loading = document.createElement('div');
            loading.innerHTML = '<div style="position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,0,0,0.8);color:white;padding:20px;border-radius:10px;z-index:9999;"><i class="fas fa-spinner fa-spin"></i> Generating PDF...</div>';
            document.body.appendChild(loading);
            
            html2canvas(ticket, {
                scale: 2,
                useCORS: true,
                allowTaint: true,
                backgroundColor: null
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const { jsPDF } = window.jspdf;
                
                // Ukuran custom untuk tiket (landscape)
                const pdf = new jsPDF({
                    orientation: 'landscape',
                    unit: 'mm',
                    format: [210, 100] // Custom size
                });
                
                // Calculate dimensions to fit
                const imgWidth = 190;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                
                pdf.addImage(imgData, 'PNG', 10, 5, imgWidth, imgHeight);
                
                const eventName = "<?= str_replace([' ', '/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', esc($ticket['title'])) ?>";
                const ticketId = "<?= str_pad($ticket['registration_id'], 6, '0', STR_PAD_LEFT) ?>";
                
                pdf.save(`Tiket_${eventName}_${ticketId}.pdf`);
                
                // Cleanup
                document.body.removeChild(loading);
                controls.style.display = 'flex';
            }).catch(error => {
                console.error('Error generating PDF:', error);
                document.body.removeChild(loading);
                controls.style.display = 'flex';
                alert('Gagal generate PDF. Coba gunakan browser Chrome/Firefox.');
            });
        }
        
        // Keyboard shortcut
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                downloadTicket();
            }
        });
        
        // Security
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('selectstart', e => e.preventDefault());
        document.addEventListener('dragstart', e => e.preventDefault());
    </script>
</body>
</html>
