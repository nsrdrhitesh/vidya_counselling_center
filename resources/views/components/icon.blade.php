@props(['name'=>'arrow'])
<svg class="icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
@case('dashboard')<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>@break
@case('users')<circle cx="9" cy="8" r="4"/><path d="M2 21v-3a7 7 0 0114 0v3M17 4a4 4 0 010 8m2 3a6 6 0 013 5"/>@break
@case('blogs')<path d="M5 3h11l4 4v14H5zM8 11h9M8 15h9M8 18h5M15 3v5h5"/>@break
@case('eye')<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>@break
@case('edit')<path d="M14 5l5 5M4 20l5-1L21 7l-5-5L4 14z"/>@break
@case('trash')<path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7M14 10v7"/>@break
@case('plus')<path d="M12 4v16M4 12h16"/>@break
@case('whatsapp')<path fill="currentColor" stroke="none" d="M17.47 14.38c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15s-.77.97-.94 1.17c-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.21-.24-.58-.49-.5-.67-.51l-.57-.01c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.11 3.22 5.11 4.52.71.31 1.27.49 1.71.63.72.23 1.37.2 1.89.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35zM12.04 21.7a9.7 9.7 0 0 1-4.94-1.35l-.36-.22-3.68.97.98-3.59-.23-.37a9.67 9.67 0 0 1-1.49-5.16 9.72 9.72 0 0 1 19.44 0 9.73 9.73 0 0 1-9.72 9.72zm8.27-17.99A11.62 11.62 0 0 0 12.04.29C5.6.29.36 5.53.36 11.98c0 2.06.54 4.07 1.56 5.84L.26 23.87l6.19-1.62a11.7 11.7 0 0 0 5.58 1.42h.01c6.44 0 11.68-5.24 11.68-11.68 0-3.12-1.21-6.06-3.41-8.28z"/>@break
@case('menu')<path d="M4 6h16M4 12h16M4 18h16"/>@break
@case('instagram')<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.7" r="1" fill="currentColor" stroke="none"/>@break
@case('facebook')<path fill="currentColor" stroke="none" d="M14 22v-9h3l.5-3.5H14V7.2c0-1 .3-1.7 1.8-1.7H18V2.3A24 24 0 0 0 15 2c-3 0-5 1.8-5 5.1v2.4H7V13h3v9z"/>@break
@case('linkedin')<path fill="currentColor" stroke="none" transform="scale(1.5)" d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zM4.943 13.394V6.169H2.542v7.225zM3.743 5.182c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248s-1.359.54-1.359 1.248c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.4V9.25c0-2.22-1.184-3.253-2.764-3.253-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z"/>@break
@case('email')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>@break
@case('close')<path d="M5 5l14 14M19 5L5 19"/>@break
@case('logout')<path d="M9 3H3v18h6M12 12h10m-4-4l4 4-4 4"/>@break
@default<path d="M5 12h14m-5-5l5 5-5 5"/>
@endswitch
</svg>
