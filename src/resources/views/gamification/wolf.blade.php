<svg viewBox="0 0 320 280" role="img" aria-label="{{ $pet->name }} · Lobo en etapa {{ $stage['name'] }}">
    <circle cx="160" cy="139" r="112" fill="#f8f5ff"/>
    <g fill="#8066b4">
        <path d="M44 81l5 13 12 4-12 4-5 13-5-13-12-4 12-4zM258 41l4 13 13 5-13 4-4 13-5-13-12-4 12-5z"/>
        <circle cx="269" cy="135" r="4"/><circle cx="86" cy="48" r="5"/>
    </g>
    <ellipse cx="160" cy="235" rx="92" ry="12" fill="#c2bfdf"/>
    <g stroke="#263450" stroke-linejoin="round" stroke-width="4">
        <path fill="#7087aa" d="M182 228Q251 248 270 198L281 162 263 170 263 141Q229 180 213 174L177 195Z"/>
        <path fill="#e5f4ff" stroke="none" d="M225 181Q242 174 260 151L259 176 277 167 261 205 249 193 249 207Z"/>
        <path fill="#7d98b9" d="M105 231Q93 152 157 142Q227 143 216 232Z"/>
        <path fill="#f5f9ff" stroke="none" d="M126 170L133 206 139 200 158 231 180 201 186 210 194 169Z"/>
        <ellipse cx="119" cy="225" rx="22" ry="11" fill="#d6e7fa"/>
        <ellipse cx="197" cy="225" rx="22" ry="11" fill="#d6e7fa"/>
        <g transform="{{ $pet->stage===1 ? 'translate(0 19) rotate(-7 160 124)' : 'translate(0 0)' }}">
            <path fill="#839dbd" d="M90 108Q78 57 96 34Q120 41 138 65L154 60 148 52 176 62 183 56 187 68Q205 45 228 34Q243 66 231 108L246 130 232 129 242 147 222 144Q195 179 161 185Q123 181 98 144L78 147 88 130 74 130Z"/>
            <path fill="#efb5b0" stroke="none" d="M97 91Q91 70 101 52L124 78ZM224 91Q231 70 222 52L199 78Z"/>
            <path fill="#526889" stroke="none" d="M110 86Q152 52 211 87L177 103 160 144 143 103Z"/>
            <path fill="#f5faff" stroke="none" d="M93 115Q129 107 147 133L160 116 175 133Q196 104 230 115L215 135 229 135Q200 172 160 182Q121 174 92 135L106 135Z"/>
            @if($pet->stage===1)
                <path fill="none" stroke-linecap="round" d="M112 116q12 14 24 0M184 116q12 14 24 0"/>
            @else
                @foreach([124,196] as $eye)
                    <ellipse cx="{{ $eye }}" cy="116" rx="9" ry="12" fill="#263450"/>
                    <circle cx="{{ $eye-3 }}" cy="111" r="3.5" stroke="none" fill="white"/>
                @endforeach
                <path fill="#ed908e" d="M150 158Q160 186 170 158Z"/>
            @endif
            <path fill="#263450" d="M149 141Q160 137 171 141Q168 152 160 152Q152 151 149 141Z"/>
            <path fill="none" stroke-width="3" stroke-linecap="round" d="M160 151v5m-15 0q8 8 15 0 8 8 15 0"/>
        </g>
        @if($pet->stage>=3)<path fill="#7460dc" d="M116 165Q160 203 205 165L204 183Q161 221 116 183Z"/>@endif
        @if($pet->stage>=4)<circle cx="160" cy="202" r="12" fill="#ffd052"/>@endif
    </g>
    @if($pet->happiness>=65)<path fill="#b7285b" d="M263 105C236 84 260 74 263 87C274 72 288 88 263 105Z"/>@endif
</svg>
