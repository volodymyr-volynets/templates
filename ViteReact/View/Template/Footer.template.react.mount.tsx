import Footer from '/../../libraries/private/Numbers/Templates/ViteReact/View/Template/Footer.template.react.tsx';
import { NFTemplateLoadProps, NFTemplateLoadLoaded, NFTemplateMountComponent } from '/src/Numbers/NFTemplateLoader.tsx';

// special function in window scope
window.nfMountFooter = function(id) {
    const props = NFTemplateLoadProps({ id: id });
    const loaded = NFTemplateLoadLoaded({ id: id });
    NFTemplateMountComponent({ id: id, component: <Footer props={props} loaded={loaded} key={props.__ts} /> });
};

// we mount all roots
$('[id^="numbers_footer"]').each(function(index) {
    let id = $(this).attr('id');
    const props = NFTemplateLoadProps({ id: id });
    const loaded = NFTemplateLoadLoaded({ id: id });
    NFTemplateMountComponent({ id: id, component: <Footer props={props} loaded={loaded} key={props.__ts} /> });
});