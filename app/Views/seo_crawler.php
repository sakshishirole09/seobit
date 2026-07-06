<!DOCTYPE html>
<html>
<head>
    <title>SEO Crawler CI4</title>

    <style>
        body {
            background:#0b0e14;
            color:#e2e8f0;
            font-family:Arial;
            margin:0;
        }

        header {
            padding:15px 25px;
            background:#12161f;
            border-bottom:1px solid #242b3a;
        }

        .container {
            display:flex;
            height:calc(100vh - 60px);
        }

        .left {
            width:300px;
            background:#12161f;
            padding:20px;
            border-right:1px solid #242b3a;
        }

        .right {
            flex:1;
            padding:20px;
            overflow:auto;
        }

        input, button {
            width:100%;
            padding:10px;
            margin-top:10px;
            border-radius:6px;
            border:none;
        }

        input {
            background:#181d28;
            color:#fff;
        }

        button {
            background:#00e5ff;
            font-weight:bold;
            cursor:pointer;
        }

        table {
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th, td {
            border:1px solid #242b3a;
            padding:8px;
            font-size:13px;
        }

        th {
            background:#12161f;
        }

        .progress {
            margin-top:15px;
            font-size:13px;
            color:#94a3b8;
        }
    </style>
</head>

<body>

<header>
    <h2>SEO Crawler (CI4)</h2>
</header>

<div class="container">

    <!-- LEFT PANEL -->
    <div class="left">

        <label>Website URL</label>
        <input type="text" id="urlInput" placeholder="example.com">

        <label>Crawl Depth</label>
        <input type="range" id="depthSlider" min="1" max="5" value="2">
        <div>Depth: <span id="depthVal">2</span></div>

        <button onclick="handleStart()">START CRAWL</button>

        <div class="progress">
            Status: <span id="statusText">Idle</span>
        </div>

    </div>

    <!-- RIGHT PANEL -->
    <div class="right">

        <h3>Results</h3>

        <table>
            <thead>
                <tr>
                    <th>URL</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Depth</th>
                </tr>
            </thead>
            <tbody id="resultsTable"></tbody>
        </table>

    </div>

</div>

<script>

let polling = null;

// depth UI
document.getElementById("depthSlider").oninput = function() {
    document.getElementById("depthVal").innerText = this.value;
};

// start crawl
function handleStart() {

    let url = document.getElementById("urlInput").value;
    let depth = document.getElementById("depthSlider").value;

    if (!url) {
        alert("Enter URL first");
        return;
    }

    document.getElementById("statusText").innerText = "Starting...";

    fetch("/start-crawl", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "url=" + encodeURIComponent(url) + "&depth=" + depth
    })
    .then(() => {
        document.getElementById("statusText").innerText = "Crawling...";
        startPolling();
    });
}

// polling results
function startPolling() {

    if (polling) clearInterval(polling);

    polling = setInterval(() => {

        fetch("/results")
        .then(res => res.json())
        .then(data => {

            let html = "";

            data.forEach(row => {
                html += `
                <tr>
                    <td>${row.url}</td>
                    <td>${row.title}</td>
                    <td>${row.meta_description}</td>
                    <td>${row.status_code}</td>
                    <td>${row.depth}</td>
                </tr>`;
            });

            document.getElementById("resultsTable").innerHTML = html;

            document.getElementById("statusText").innerText =
                "Pages Crawled: " + data.length;

        });

    }, 2000);
}

</script>

</body>
</html>