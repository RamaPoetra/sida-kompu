<!DOCTYPE html>
<html>
<head>
    <style>
        @page { margin: 1cm; }
        
        body { 
            font-family: Arial, sans-serif; 
        }
        
        .page { 
            page-break-after: always; 
        }
        
        .judul {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .table-foto {
            width: 100%;
            height: 26.5cm;
            border-collapse: collapse;
        }
        
        .cell {
            height: 13.25cm;
            text-align: center;
            vertical-align: middle;
        }
        
        .foto-frame {
            width: 85%;
            height: 12cm;
            border: 1px solid #686868;
            padding: 5px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9f9f9;
        }
        
        .foto-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain; 
        }

        .link-info {
            margin-top: 5px;
            font-size: 12px;
            color: #0044cc;
            word-wrap: break-word;
            word-break: break-all;
            padding: 0 40px;
        }

        .platform-label {
            font-weight: bold;
            color: #333;
            font-size: 11px;
            text-transform: uppercase;
        }

        </style>
        
</head>
<body>

    @foreach($items as $bulanKey => $list)
    @php
        $namaBulan = \Carbon\Carbon::createFromFormat('Y-m', $bulanKey)
                        ->translatedFormat('F Y');
    @endphp
    
        @foreach($list->chunk(2) as $page)
        <div class="page">
            <div class="judul">{{ strtoupper($namaBulan) }}</div>
    
            <table class="table-foto">
            @foreach($page as $item)
            <tr>
                <td class="cell">
                    <div class="foto-frame">
                        <img src="{{ public_path('uploads/'.$item['foto']) }}">
                    </div>

                    <div class="link-info">
                        @if(!empty($item['link']))
                            <span class="platform-label">Link :</span>
                            <br>
                            <a href="{{ $item['link'] }}" style="text-decoration: none; color: #0044cc; font-size: 10px;">
                                {{ $item['link'] }}
                            </a>
                        @else
                            <span style="color: #999; font-style: italic; font-size: 11px;">
                                Tidak ada link tambahan
                            </span>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </table>
        </div>
        @endforeach
    
    @endforeach

</body>
</html>
