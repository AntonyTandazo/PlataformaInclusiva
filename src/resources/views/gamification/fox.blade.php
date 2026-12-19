<svg viewBox="0 0 320 280" role="img" aria-label="{{ $pet->name }} en etapa {{ $stage['name'] }}">
    <circle cx="160" cy="139" r="112" fill="#f8f5ff"/>
    <g fill="#8066b4">
        <path d="M44 81l5 13 12 4-12 4-5 13-5-13-12-4 12-4zM258 41l4 13 13 5-13 4-4 13-5-13-12-4 12-5z"/>
        <circle cx="269" cy="135" r="4"/><circle cx="86" cy="48" r="5"/>
    </g>
    <ellipse cx="160" cy="235" rx="92" ry="12" fill="#c2bfdf"/>
    @if($pet->stage===1)
        <path d="M160 49C102 49 54 232 160 232S218 49 160 49Z" fill="#ffda94" stroke="#563658" stroke-width="5"/>
        <path d="M108 131l24 16 28-24 28 24 24-16" fill="none" stroke="#a74d27" stroke-width="9"/>
        <g fill="#fff8df"><circle cx="142" cy="95" r="9"/><circle cx="187" cy="174" r="14"/><circle cx="131" cy="193" r="9"/></g>
    @else
    <g stroke="#542f4c" stroke-width="4" stroke-linejoin="round">
        <path fill="#ef8540" d="M182 224Q260 247 267 146Q251 166 227 160Q179 155 182 224Z"/>
        <path fill="#fff4dc" d="M267 146Q249 166 227 160L240 177 227 185 253 196Q266 174 267 146Z"/>
        <path fill="#ed7736" d="M118 232Q92 158 160 140Q228 158 202 232Z"/>
        <ellipse cx="160" cy="200" rx="25" ry="30" fill="#fff4dc"/>
        <path fill="#f68a42" d="M92 116L85 39Q114 45 136 71Q160 66 184 71Q206 45 235 39L228 116Q253 160 160 185Q67 160 92 116Z"/>
        <path fill="#fff4dc" stroke="none" d="M90 132Q136 121 160 152Q184 121 230 132Q226 166 160 183Q94 162 90 132Z"/>
        <path fill="#ce5263" stroke="none" d="M99 61L121 82 102 93ZM221 61L199 82 218 93Z"/>
        <path fill="none" stroke-linecap="round" d="M114 121Q124 108 134 121M186 121Q196 108 206 121M149 161Q160 171 171 161"/>
        <path fill="#542f4c" d="M152 146H168L160 154Z"/>
        @if($pet->stage>=3)<path fill="#6754b9" d="M122 176Q160 193 198 176L198 193Q160 209 122 193Z"/>@endif
        @if($pet->stage>=4)<path fill="#ffd052" d="M134 63L125 29 149 41 160 15 171 41 195 29 186 63Z"/>@endif
    </g>
    @endif
    @if($pet->happiness>=65)<path fill="#b7285b" d="M263 105C236 84 260 74 263 87C274 72 288 88 263 105Z"/>@endif
</svg>
