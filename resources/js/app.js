import Alpine from '@alpinejs/csp';
import dropdown from './dropdown';
import header from './header';
import menu from './menu';
import theme from './theme';

Alpine.data('themeSwitch', theme);
Alpine.data('mobileMenu', menu);
Alpine.data('siteHeader', header);
Alpine.data('dropdown', dropdown);
Alpine.start();
