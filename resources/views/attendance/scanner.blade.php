@extends('layouts.app')

@section('content')

<h1>QR Attendance Scanner</h1>

<br>

<select id="scan_type">

    <option value="Log In">Log In</option>
    <option value="Log Out">Log Out</option>

</select>

<br><br>

<input
    type="text"
    id="remarks"
    placeholder="Remarks"
>

<br><br>

<div id="reader" style="width:400px;"></div>

<br>

<div id="result"></div>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
const result = document.getElementById('result');
let scanner;
let isProcessing = false;

result.innerHTML = '<p style="color:#2563eb;"><b>Scanner page loaded.</b> Starting camera scanner...</p>';

function onScanSuccess(decodedText)
{
    if (isProcessing) {
        return;
    }

    isProcessing = true;
    result.innerHTML = '<p style="color:#2563eb;"><b>QR detected.</b> Saving attendance...</p>';

    fetch('{{ url('/scan-attendance') }}', {

        method:'POST',

        headers:{
            'Content-Type':'application/json',
            'Accept':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },

        body:JSON.stringify({

            qr_code:decodedText,
            scan_type:document.getElementById('scan_type').value,
            remarks:document.getElementById('remarks').value

        })

    })

    .then(async res => {
        const data = await res.json().catch(() => null);

        if (!res.ok) {
            throw new Error((data && data.message) ? data.message : 'Unable to save attendance.');
        }

        return data;
    })

    .then(data => {

        if(data.success)
        {
            result.innerHTML = `

                <div style="
                    background:white;
                    padding:20px;
                    border-radius:10px;
                    box-shadow:0 3px 10px #ccc;
                    max-width:400px;
                ">

                    <h2 style="color:green;">
                        Successfully Scanned
                    </h2>

                    <p>
                        <b>Name:</b>
                        ${data.student.last_name},
                        ${data.student.first_name}
                    </p>

                    <p>
                        <b>LRN:</b>
                        ${data.student.lrn}
                    </p>

                    <p>
                        <b>Grade & Section:</b>
                        ${data.student.grade}
                        -
                        ${data.student.section}
                    </p>

                    <p>
                        <b>Time:</b>
                        ${data.time}
                    </p>

                </div>

            `;
        }
        else
        {
            result.innerHTML = `
                <p style="color:red;">
                    <b>Scan failed:</b>
                    ${data.message || 'Student not found.'}
                </p>
            `;
        }
    })
    .catch(error => {
        result.innerHTML = `
            <p style="color:red;">
                <b>Scanner error:</b>
                ${error.message}
            </p>
        `;
    })
    .finally(() => {
        setTimeout(() => {
            isProcessing = false;
        }, 2000);
    });
}

function onScanFailure(error)
{
    // The scanner calls this often while looking for a QR code, so no alert is needed.
}

if (typeof Html5QrcodeScanner === 'undefined') {
    result.innerHTML = `
        <p style="color:red;">
            <b>Scanner library did not load.</b>
            Please check your internet connection or install the library locally.
        </p>
    `;
} else {
    Html5Qrcode.getCameras()
        .then(cameras => {
            if (!cameras.length) {
                result.innerHTML = `
                    <p style="color:red;">
                        <b>No camera found.</b>
                        Please allow camera access or use a device with a camera.
                    </p>
                `;
                return;
            }

            result.innerHTML = '<p style="color:#2563eb;"><b>Camera found.</b> Click Start Scanning, then allow camera permission.</p>';

            scanner = new Html5QrcodeScanner(
                "reader",
                {
                    fps:10,
                    qrbox:250
                }
            );

            scanner.render(onScanSuccess, onScanFailure);
        })
        .catch(error => {
            result.innerHTML = `
                <p style="color:red;">
                    <b>Camera error:</b>
                    ${error}
                </p>
                <p>
                    Camera scanning usually works only on HTTPS or localhost.
                    If you are using an http:// IP address, try localhost or enable HTTPS.
                </p>
            `;
        });
}

</script>

@endsection
