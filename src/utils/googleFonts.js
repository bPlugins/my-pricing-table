/**
 * Applies the "Load Google Fonts" setting (Pricing Table > Help And Demo > Settings) to bpl-tools, before
 * anything renders. Imported first in src/index.js.
 *
 * includes/class-bppt-settings.php prints window.bpptGoogleFonts. Without it Google Fonts stay off.
 */
import { setGoogleFonts } from '../../../bpl-tools/utils/googleFonts';

const { enabled = false, settingsUrl = '' } = window.bpptGoogleFonts || {};

setGoogleFonts({ enabled: true === enabled, settingsUrl });
