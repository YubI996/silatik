<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Silatik pdf</title>

    <style type="text/css">
        * {
            font-family: Verdana, Arial, sans-serif;
            font-size: 11px;
        }

        table {
            font-size: x-small;
            table-layout: auto;
            width: 100%;
        }

        tr {
            margin: 40px;
            padding: 40px;
        }

        .tr {
            margin: 40px;
            padding: 40px;
        }

        table,
        th,
        td {
            /* border: 1px solid black; */
            border-collapse: collapse;
        }

        .th,
        .td {
            /* border: 1px solid black; */
            border-collapse: collapse;
        }

        .table {
            display: table;
            border-collapse: separate;
            box-sizing: border-box;
            text-indent: initial;
            border-spacing: 2px;
            border-color: grey;
        }

        .intable {
            border: 1px solid black;
            border-collapse: collapse;
        }

        .bortop {
            border-top: 1px solid black;
        }

        .borleft {
            border-left: 1px solid black;
        }

        .txcenter {
            text-align: center;
        }

        .pad10 {
            padding: 10px;
        }

        .padx10 {
            padding-left: 10px;
            padding-right: 10px;
        }

        .pady10 {
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .pady20 {
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .padt10 {
            padding-top: 10px;
        }

        .padb10 {
            padding-bottom: 10px;
        }

        .padt20 {
            padding-top: 20px;
        }

        .padb20 {
            padding-bottom: 20px;
        }

        .padt30 {
            padding-top: 30px;
        }

        .padb30 {
            padding-bottom: 30px;
        }
    </style>

    <!-- /////////font -->
    <style>
        .fz20 {
            font-size: 20px;
        }

        .fz16 {
            font-size: 16px;
        }

        .fz15 {
            font-size: 15px;
        }

        .fz14 {
            font-size: 14px;
        }

        .bold {
            font-weight: bold;
        }

        ol[type='I'] {
            list-style-type: upper-roman;
        }

        ol[type='I']>li::marker {
            font-weight: bold !important;
            /* Make the number bold */
        }

        ol .boldtho {
            font-weight: bolder;
        }

        .normalx {
            font-weight: normal;
        }
    </style>

    <!-- /////// page number and header//////////// -->
    <style>
        @page {
            margin-top: 40px;
        }

        .header .pagenum:before {
            content: counter(page);
        }

        .header {
            position: fixed;
            top: 0px;
            margin-top: -110px !important;
        }

        .jobdesc {
            page-break-after: always;
        }

        .jobdesc:last-child {
            page-break-after: never;
        }

        .flyleaf {
            page-break-after: always;
        }
    </style>

    <!-- style div to table -->
    <style>
        /* Style for the table container */
        .table-container {
            display: table;
            width: 100%;
        }

        /* Style for table row */
        .row {
            display: table-row;
        }

        /* Style for table cell */
        .cell {
            font-size: 12px !important;
            display: table-cell;
            padding: 8px;
            border: 1px solid black;
        }

        .cellx {
            font-size: 12px !important;
            padding: 2px 8px !important;
            margin: 2px 2px !important;
        }

        /* Style for table cell with rowspan */
        .cell[rowspan] {
            position: relative;
        }

        /* Style for table cell content */
        .cell-content {
            position: relative;
        }

        ol {
            padding-bottom: 10px !important;
            padding-top: 10px !important;
        }

        li {
            padding-bottom: 5px;
        }
    </style>
</head>

<body style="border: 0px solid black;">

    <!-- ///// lembar ke 2 -->
    <div class="jobdesc" style="padding: 0px 40px 0px 40px;">
        <div class="padb20" style="text-align: center;">
            <div style="font-size: 13px;font-weight:bold;padding-top:15px;">REPORTING SILATIK</div>
        </div>
        <div class="table-container normalx">
            <div class="row">
                <div class="cell cellx" style="width:100px;border:0px;padding-left: 0px !important;">
                    Nama
                </div>
                <div class="cell cellx" style="border:0px">
                     : {{ $user->name }}
                </div>
            </div>
            <div class="row">
                <div class="cell cellx" style="width:100px;border:0px;padding-left: 0px !important;">
                    OPD
                </div>
                <div class="cell cellx" style="border:0px">
                     : {{ $user->desc_opd }}
                </div>
            </div>
            <div class="row">
                <div class="cell cellx" style="width:100px;border:0px;padding-left: 0px !important;">
                    Bagian
                </div>
                <div class="cell cellx" style="border:0px">
                     : {{ $user->bagian }}
                </div>
            </div>
            <div class="row">
                <div class="cell cellx" style="width:100px;border:0px;padding-left: 0px !important;">
                    Tanggal
                </div>
                <div class="cell cellx" style="border:0px">
                     : {{ $from }} - {{ $to }}
                </div>
            </div>
        </div>
        {{-- // --}}
        <br>
        <div style="font-size: 12px;padding-top:15px;padding-bottom:10px;">List laporan pengerjaan :</div>
        <div class="table-container normalx">
            <div class="row">
                <div class="cell cellx" style="width:20px;">
                    No.
                </div>
                <div class="cell cellx" style="border-left:0px">
                    Laporan Aduan
                </div>
                <div class="cell cellx" style="border-left:0px">
                    Object Peloran
                </div>
                <div class="cell cellx" style="border-left:0px">
                    Subject
                </div>
                <div class="cell cellx" style="border-left:0px">
                    Task
                </div>
            </div>
            @foreach($jobs as $key => $job)
            <div class="row">
                <div class="cell cellx" style="border-top:0px">
                    {{$key + 1}}
                </div>
                <div class="cell cellx" style="border-left:0px;border-top:0px">
                    {{$job->report_name}}
                </div>
                <div class="cell cellx" style="border-left:0px;border-top:0px">
                    {{$job->object_pelaporan}}
                </div>
                <div class="cell cellx" style="border-left:0px;border-top:0px">
                    {{$job->subject}}
                </div>
                <div class="cell cellx" style="border-left:0px;border-top:0px">
                    @foreach($job->task as $key => $task)
                        <div>- {{$task->task}}.</div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <p style="height: 120px;">&nbsp;</p>

        <p style="height: 120px;">&nbsp;</p>

    </div>
</body>

</html>