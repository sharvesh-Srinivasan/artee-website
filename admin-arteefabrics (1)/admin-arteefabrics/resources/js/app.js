import './bootstrap';
import * as bootstrap from 'bootstrap';
import jQuery from 'jquery';
// import 'tinymce';

window.$ = window.jQuery = jQuery;
window.bootstrap = bootstrap;



// Add this to your scripts section
$(document).ready(function() {
    $('#categories').select2({
        placeholder: 'Select categories',
        allowClear: true,
        width: '100%'
    });
});