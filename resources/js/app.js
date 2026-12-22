import Alpine from '@alpinejs/csp';
import countdown from './countdown';
import dropdown from './dropdown';
import header from './header';
import hero from './hero';
import menu from './menu';
import parallax from './parallax';
import scroll from './scroll';
import theme from './theme';

Alpine.data('themeSwitch', theme);
Alpine.data('mobileMenu', menu);
Alpine.data('siteHeader', header);
Alpine.data('dropdown', dropdown);
Alpine.data('heroVideo', hero);
Alpine.data('countdown', countdown);
Alpine.start();
scroll();
parallax();
