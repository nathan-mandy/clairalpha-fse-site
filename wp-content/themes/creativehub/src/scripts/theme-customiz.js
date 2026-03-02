function onDocumentReady() {

    // Border Radius Value set
    const buttonlink = document.querySelectorAll('.wp-block-button__link');
    if (buttonlink.length > 0) {
        buttonlink.forEach(buttonradius => {
            const styleAttr = buttonradius.getAttribute('style');
            if (styleAttr) {
                const radiusMatch = styleAttr.match(/border-radius:\s*([^;]+)/);
                if (radiusMatch) {
                    const radius = radiusMatch[1];
                    buttonradius.style.setProperty('--border-radius-set', radius);
                }
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', onDocumentReady);
