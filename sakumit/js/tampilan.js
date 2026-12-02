// Perbaikan untuk tampilan.js - Fokus pada solusi masalah Webcam

$(document).ready(function () {
  var canvas = document.getElementById("c");
  var ctx = canvas.getContext("2d");
  var webcamInitialized = false;
  var webcamInitializing = false;
  var webcamRetryCount = 0;
  var maxRetries = 3;
  
  $("#c").hide();
  $("#hapus_gambar").hide();
  $("#valid-feedback").hide();
  $("#tooltip1").hide();
  $("#tooltip2").hide();
  $("#tooltip3").hide();

  // Fungsi untuk menginisialisasi webcam dengan pengecekan dan penanganan error yang lebih baik
  function initializeWebcam() {
    if (webcamInitializing) return; // Hindari inisialisasi ganda
    
    webcamInitializing = true;
    try {
      // Reset webcam dulu jika sebelumnya sudah pernah diinisialisasi
      try {
        Webcam.reset();
      } catch (e) {
        console.log("Webcam belum diinisialisasi sebelumnya");
      }
      
      Webcam.set({
        width: 320,
        height: 240,
        image_format: "jpeg",
        jpeg_quality: 90,
        force_flash: false,
        flip_horiz: true,
        fps: 15
      });
      
      // Event handler untuk error webcam
      Webcam.on('error', function(err) {
        webcamInitializing = false;
        console.error('Error webcam:', err);
        
        if (webcamRetryCount < maxRetries) {
          webcamRetryCount++;
          console.log(`Mencoba lagi (${webcamRetryCount}/${maxRetries})...`);
          setTimeout(initializeWebcam, 1000); // Coba lagi setelah 1 detik
        } else {
          alert('Tidak dapat mengakses kamera. Periksa izin kamera atau gunakan browser lain.');
        }
      });
      
      // Event handler saat webcam berhasil dimuat
      Webcam.on('live', function() {
        webcamInitializing = false;
        webcamInitialized = true;
        webcamRetryCount = 0;
        console.log("Webcam berhasil dimuat!");
        $("#ambil_foto").show();
        $("#simpan_gambar").hide();
        $("#batal_simpan").hide();
      });
      
      // Lampirkan webcam ke elemen
      setTimeout(function() {
        try {
          Webcam.attach("#my_camera");
        } catch (e) {
          webcamInitializing = false;
          console.error("Error saat attach webcam:", e);
          alert("Error akses kamera: " + e.message);
        }
      }, 500); // Tambahkan delay kecil
      
    } catch (e) {
      webcamInitializing = false;
      console.error("Error inisialisasi webcam:", e);
      alert("Error inisialisasi webcam: " + e.message);
    }
  }

  $("#btn_cari_nik")
    .off("click")
    .on("click", function () {
      var nik = $("#nik").val();
      $.ajax({
        type: "POST",
        url: "cek_nik.php",
        data: { nik: nik },
        success: function (data) {
          $("#load_data_cocok").html(data);
        },
      });
    });

  $("#keperluan").on("change", function (event) {
    if (event.target.value == "Lainnya") {
      $("#keperluan").hide();
      $("#div_keperluan_lain").show();
    }
  });

  $("#btn_back_keperluan_lain")
    .off("click")
    .on("click", function () {
      $("#keperluan").show();
      $("#div_keperluan_lain").hide();
      $("#keperluan_lain").val("");
    });

  $("#button_simpan")
    .off("click")
    .on("click", function (event) {
      var keperluan = $("#keperluan").find(":selected").val();
      var keperluan_lain = $("#keperluan_lain").val();
      var canvas_foto = document.forms["myForm"]["foto"].value;
      var nik = $("#nik").val();
      var dataURL = canvas.toDataURL();
      var is_all_valid = true;

      if (canvas_foto != "ada") {
        is_all_valid = false;
        $("#tooltip1").fadeIn(100).delay(3500).fadeOut(1000);
        $("#buka_kamera").css("border", "1px solid #b7effb");
        event.preventDefault();
        event.stopPropagation();
      }

      if (nik == "") {
        is_all_valid = false;
        $("#tooltip2").fadeIn(100).delay(3500).fadeOut(1000);
      }

      if (keperluan == "") {
        is_all_valid = false;
        $("#tooltip3").fadeIn(100).delay(3500).fadeOut(1000);
      } else if (keperluan == "Lainnya" && keperluan_lain == "") {
        is_all_valid = false;
        $("#tooltip3").fadeIn(100).delay(3500).fadeOut(1000);
      }

      if (is_all_valid) {
        var data = $(".form-user").serialize() + "&img=" + dataURL;
        console.log(data);
        $.ajax({
          type: "POST",
          url: "aksi.php",
          data: data,
          success: function () {
            $("#tampildata").load("tampil.php");
          },
        });
        $("#valid-feedback").fadeIn(1500).delay(3500).fadeOut(1500);
        document.getElementById("form-user-id").reset();
        document.getElementById("c").innerHTML = "";
        document.getElementById("foto_canvas").value = "tidak ada";
        $("#buka_kamera").css("border", "none");
        $("#c").hide();
        $("#gambar_form").show();
        $("#hapus_gambar").hide();
        $("#buka_kamera").show();
        event.preventDefault();
        event.stopPropagation();
        location.reload(true);
      }
    });

  $("#myModal").on("shown.bs.modal", function () {
    // Inisialisasi webcam setelah modal benar-benar terbuka
    setTimeout(function() {
      initializeWebcam();
    }, 1000);
  });
  
  $("#buka_kamera").click(function () {
    webcamInitialized = false;
    webcamInitializing = false;
    // Inisialisasi akan dilakukan oleh event "shown.bs.modal"
  });

  $("#ambil_foto").click(function () {
    // Pastikan webcam sudah diinisialisasi
    if (!webcamInitialized) {
      alert("Webcam belum siap. Mohon tunggu sebentar.");
      return;
    }
    
    // take snapshot and get image data
    $("#ambil_foto").hide();
    $("#simpan_gambar").show();
    $("#batal_simpan").show();

    try {
      Webcam.freeze();
    } catch (e) {
      console.error("Error saat freeze webcam:", e);
      alert("Gagal mengambil foto. Coba lagi.");
      $("#ambil_foto").show();
      $("#simpan_gambar").hide();
      $("#batal_simpan").hide();
    }
  });

  $("#simpan_gambar").click(function () {
    try {
      Webcam.snap(function (data_uri) {
        // display results in page
        var image = new Image();
        image.onload = function () {
          ctx.drawImage(image, 0, 0);
        };
        image.src = data_uri;
      });
      document.getElementById("foto_canvas").value = "ada";
      $("#ambil_foto").show();
      $("#c").show();
      $("#gambar_form").hide();
      $("#buka_kamera").hide();
      $("#hapus_gambar").show();
      
      try {
        Webcam.reset();
        webcamInitialized = false;
      } catch (e) {
        console.error("Error saat reset webcam:", e);
      }
      
      // Tutup modal setelah gambar disimpan
      $("#myModal").modal('hide');
      
    } catch (e) {
      alert("Error mengambil gambar: " + e.message);
      console.error("Error mengambil gambar:", e);
    }
  });

  $("#hapus_gambar").click(function () {
    document.getElementById("c").innerHTML = "";
    document.getElementById("foto_canvas").value = "tidak ada";
    $("#c").hide();
    $("#gambar_form").show();
    $("#hapus_gambar").hide();
    $("#buka_kamera").show();
  });

  $("#batal_simpan").click(function () {
    try {
      Webcam.unfreeze();
      $("#simpan_gambar").hide();
      $("#batal_simpan").hide();
      $("#ambil_foto").show();
    } catch (e) {
      console.error("Error saat batal simpan:", e);
      // Fallback jika gagal unfreeze
      try {
        Webcam.reset();
        initializeWebcam();
      } catch (e2) {
        console.error("Error saat reset webcam:", e2);
      }
    }
  });

  // Perbaikan pada fungsi hide modal
  $("#myModal").on("hidden.bs.modal", function () {
    try {
      Webcam.reset();
      webcamInitialized = false;
      webcamInitializing = false;
    } catch (e) {
      console.error("Error saat menutup modal:", e);
    }
  });

  $("#tutup_kamera").click(function () {
    try {
      Webcam.reset();
      webcamInitialized = false;
      webcamInitializing = false;
    } catch (e) {
      console.error("Error saat tutup kamera:", e);
    }
  });

  $("#myInput").on("keyup", function () {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function () {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
  });

  $(document).on("change", "#location", function () {
    var p = this.value;
    $.ajax({
      url: "paging.php",
      method: "POST",
      data: { p: p },
      success: function (data) {
        $("#tabel_siswa").html(data);
      },
    });
  });

  /*Pagination*/
  $(document).on("click", ".page-link", function () {
    var mode = this.id.split(",");
    var page = mode[0];
    var p = mode[1];
    $.ajax({
      url: "paging.php",
      method: "POST",
      data: { page: page, p: p },
      success: function (data) {
        $("#tabel_siswa").html(data);
      },
    });
  });
  
  /*Hapus data tamu*/
  $(".remove").click(function () {
    var id = $(this).parents("tr").attr("id");
    var image = $(this).parents("tr").attr("class");

    if (confirm("Yakin ingin menghapus data ini?")) {
      $.ajax({
        url: "delete.php",
        type: "POST",
        data: { id: id, image: image },
        error: function () {
          alert("something wrong !!");
        },
        success: function () {
          $("#tampildata").load("tampil.php");
          alert("Hapus data sukses !");
        },
      });
    }
  });

  // Efek hover untuk tombol home
  $("#homeButton").hover(
    function () {
      $(this).css({
        "background-color": "#2e7d32",
        transform: "translateY(-2px)",
        "box-shadow": "0 4px 8px rgba(0,0,0,0.1)",
      });
    },
    function () {
      $(this).css({
        "background-color": "#4CAF50",
        transform: "translateY(0)",
        "box-shadow": "none",
      });
    }
  );

  $("#homeButton").mousedown(function () {
    $(this).css({
      "background-color": "#1b5e20",
      transform: "translateY(1px)",
    });
  });

  $("#homeButton").mouseup(function () {
    $(this).css({
      "background-color": "#2e7d32",
      transform: "translateY(-2px)",
    });
  });
});

// Additional JavaScript functions for enhanced print functionality
// Add this to your existing tampilan.js or create a new file

// Print functionality enhancement
$(document).ready(function() {
    // Initialize date inputs with current month range
    initializeDateRange();
    
    // Add event listeners for enhanced UX
    setupPrintEventListeners();
    
    // Setup keyboard shortcuts
    setupKeyboardShortcuts();
});

// Initialize date range to current month
function initializeDateRange() {
    const today = new Date();
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    
    $("#tanggal_dari").val(formatDateForInput(firstDay));
    $("#tanggal_sampai").val(formatDateForInput(lastDay));
}

// Format date for HTML input
function formatDateForInput(date) {
    return date.toISOString().split('T')[0];
}

// Setup enhanced event listeners
function setupPrintEventListeners() {
    // Auto-fill common date ranges
    $(document).on('click', '.date-preset', function() {
        const preset = $(this).data('preset');
        const dates = getDatePreset(preset);
        
        $("#tanggal_dari").val(dates.from);
        $("#tanggal_sampai").val(dates.to);
        
        // Trigger validation
        $("#tanggal_dari").trigger('change');
    });
    
    // Enhanced form validation with real-time feedback
    $("#tanggal_dari, #tanggal_sampai").on('input change', function() {
        validateDateRange();
        updateDataCountPreview();
    });
    
    // Filter keperluan change handler
    $("#filter_keperluan").change(function() {
        updateDataCountPreview();
    });
    
    // Double-click on print buttons for quick export with current month
    $(".btn-print").dblclick(function(e) {
        e.preventDefault();
        const type = $(this).data('type');
        quickExport(type);
    });
}

// Get date presets
function getDatePreset(preset) {
    const today = new Date();
    let from, to;
    
    switch(preset) {
        case 'today':
            from = to = formatDateForInput(today);
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            from = to = formatDateForInput(yesterday);
            break;
        case 'this_week':
            const startOfWeek = new Date(today);
            startOfWeek.setDate(today.getDate() - today.getDay());
            from = formatDateForInput(startOfWeek);
            to = formatDateForInput(today);
            break;
        case 'this_month':
            from = formatDateForInput(new Date(today.getFullYear(), today.getMonth(), 1));
            to = formatDateForInput(new Date(today.getFullYear(), today.getMonth() + 1, 0));
            break;
        case 'last_month':
            from = formatDateForInput(new Date(today.getFullYear(), today.getMonth() - 1, 1));
            to = formatDateForInput(new Date(today.getFullYear(), today.getMonth(), 0));
            break;
        default:
            from = to = formatDateForInput(today);
    }
    
    return { from: from, to: to };
}

// Validate date range with visual feedback
function validateDateRange() {
    const dari = new Date($("#tanggal_dari").val());
    const sampai = new Date($("#tanggal_sampai").val());
    const warningDiv = $("#dateWarning");
    const buttons = $("#btnPreview, #btnCetak");
    
    if ($("#tanggal_dari").val() && $("#tanggal_sampai").val() && dari > sampai) {
        warningDiv.show().html(
            '<i class="fa fa-exclamation-triangle"></i> ' +
            'Tanggal sampai tidak boleh lebih kecil dari tanggal mulai!'
        );
        buttons.prop('disabled', true);
        return false;
    } else {
        warningDiv.hide();
        buttons.prop('disabled', false);
        return true;
    }
}

// Update data count preview (optional feature)
function updateDataCountPreview() {
    if (!validateDateRange() || !$("#tanggal_dari").val() || !$("#tanggal_sampai").val()) {
        return;
    }
    
    // Debounce the request
    clearTimeout(window.previewTimeout);
    window.previewTimeout = setTimeout(function() {
        const formData = {
            action: 'preview',
            tanggal_dari: $("#tanggal_dari").val(),
            tanggal_sampai: $("#tanggal_sampai").val(),
            filter_keperluan: $("#filter_keperluan").val()
        };
        
        $.ajax({
            url: 'export_handler.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                showDataCountBadge(response.count);
            },
            error: function() {
                hideDataCountBadge();
            }
        });
    }, 500);
}

// Show data count badge
function showDataCountBadge(count) {
    let badge = $("#dataCountBadge");
    if (badge.length === 0) {
        badge = $('<small id="dataCountBadge" class="badge badge-info ml-2"></small>');
        $("#printModalLabel").append(badge);
    }
    
    badge.text(count + ' data ditemukan').show();
}

// Hide data count badge
function hideDataCountBadge() {
    $("#dataCountBadge").hide();
}

// Quick export without modal (double-click feature)
function quickExport(type) {
    if (!confirm('Export data bulan ini sebagai ' + type.toUpperCase() + '?')) {
        return;
    }
    
    const today = new Date();
    const formData = {
        action: 'export',
        type: type,
        tanggal_dari: formatDateForInput(new Date(today.getFullYear(), today.getMonth(), 1)),
        tanggal_sampai: formatDateForInput(new Date(today.getFullYear(), today.getMonth() + 1, 0)),
        filter_keperluan: ''
    };
    
    executeExport(formData);
}

// Execute export with form submission
function executeExport(formData) {
    const form = $('<form>', {
        'method': 'POST',
        'action': 'export_handler.php',
        'target': '_blank'
    });
    
    $.each(formData, function(key, value) {
        form.append($('<input>', {
            'type': 'hidden',
            'name': key,
            'value': value
        }));
    });
    
    $('body').append(form);
    form.submit();
    form.remove();
}

// Setup keyboard shortcuts
function setupKeyboardShortcuts() {
    $(document).keydown(function(e) {
        // Alt + E for Excel
        if (e.altKey && e.keyCode === 69) {
            e.preventDefault();
            $('.btn-print[data-type="excel"]').click();
        }
        // Alt + W for Word
        else if (e.altKey && e.keyCode === 87) {
            e.preventDefault();
            $('.btn-print[data-type="word"]').click();
        }
        // Alt + P for PDF
        else if (e.altKey && e.keyCode === 80) {
            e.preventDefault();
            $('.btn-print[data-type="pdf"]').click();
        }
    });
}

// Enhanced modal with date presets
function enhancePrintModal() {
    const datePresets = `
        <div class="row mb-3">
            <div class="col-12">
                <small class="text-muted">Pilih cepat:</small><br>
                <button type="button" class="btn btn-outline-secondary btn-sm date-preset mr-1" data-preset="today">Hari Ini</button>
                <button type="button" class="btn btn-outline-secondary btn-sm date-preset mr-1" data-preset="yesterday">Kemarin</button>
                <button type="button" class="btn btn-outline-secondary btn-sm date-preset mr-1" data-preset="this_week">Minggu Ini</button>
                <button type="button" class="btn btn-outline-secondary btn-sm date-preset mr-1" data-preset="this_month">Bulan Ini</button>
                <button type="button" class="btn btn-outline-secondary btn-sm date-preset" data-preset="last_month">Bulan Lalu</button>
            </div>
        </div>
    `;
    
    // Add date presets before the date inputs
    $(datePresets).insertBefore('.date-filter-form .row:first');
}

// Initialize enhanced features when modal is ready
$('#printModal').on('shown.bs.modal', function () {
    if (!$('.date-preset').length) {
        enhancePrintModal();
    }
    updateDataCountPreview();
});

// Format tanggal Indonesia untuk display
function formatTanggalIndo(tanggal) {
    const bulan = [
        '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    const date = new Date(tanggal);
    return date.getDate() + ' ' + bulan[date.getMonth() + 1] + ' ' + date.getFullYear();
}

// Show loading with custom message
function showLoadingWithMessage(message) {
    $("#loadingSpinner p").text(message || 'Sedang memproses data...');
    $("#loadingSpinner").show();
    $(".date-filter-form").hide();
}

// Hide loading
function hideLoading() {
    $("#loadingSpinner").hide();
    $(".date-filter-form").show();
}