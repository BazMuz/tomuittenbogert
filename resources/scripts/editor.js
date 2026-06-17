import '../styles/editor.css';
import domReady from '@wordpress/dom-ready';

domReady(() => {
  // eventuele editor-logica
  console.log(__BUILD_TIMESTAMP__);
});
