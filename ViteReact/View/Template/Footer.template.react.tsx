import React, { useState, useRef, useLayoutEffect, useEffect } from '/node_modules/react';
import styled from '/node_modules/styled-components';
import { HTML } from '@nm/@numbers-framework/frontend-react';
import { InternalizationGlobal, loc, Loc, decode_html_entity, setI18nGroupId } from '/src/Numbers/Internalization.jsx';
import { array_merge_hard_objects, array_append_key_value, array_group_by_column } from '/src/Numbers/Functions.js';
import { WebStorageGetSessionItem, WebStorageSetSessionItem, WebStorageGetItem } from '/src/Numbers/WebStorage.jsx';
import { Avatar } from '/src/Numbers/Avatar.jsx';
// import tailwind 4 via 2 helpers
import '/src/Numbers/view_tailwind.css';
import '/src/tailwind.css';

const FooterHolder = styled.div``;
const FooterItem = styled.div``;
const FooterUl = styled.ul`
    padding-left: 0.25em;
`;

function Footer({ props, loaded }: any) {
    const {
        footer_items: FooterItems,
        authorized: Authorized,
        brand_logo: BrandLogo,
        brand_name: BrandName,
        brand_credits: BrandCredits,
    } = props;

    const {
        Internalization,
        Users,
    } = loaded;

    InternalizationGlobal.Groups = Internalization.Groups;
    InternalizationGlobal.Settings = Internalization.Settings;
    const User = Users.Settings;

    const renderFooterItems = () => {
        let listItems = Object.values(FooterItems).map(item => {
            return (
                <FooterItem className="col col-md-2 tw:text-left">
                    {item['name_loc']}
                    {!!item['options'] && (
                        <FooterUl>
                            {renderFooterItemInner(item['options'])}
                        </FooterUl>
                    )}
                </FooterItem>
            );
        });
        return (
            <>
                <FooterHolder className="row">
                    {listItems}
                </FooterHolder>
            </>
        );
    };

    const renderFooterItemInner = (items) => {
        let listItems = Object.values(items).map(item => {
            return (
                <li>
                    <a href={item['url']}>
                        {!!item['icon'] && (
                            <>
                                <HTML.Icon tag="i" type={item['icon']} />
                                {' '}
                            </>
                        )}
                        {item['name_loc']}
                    </a>
                </li>
            );
        });
        return (
            <>
                {listItems}
            </>
        );
    };

    return (
        <>
            <footer id="footer" className="footer">
                <div class="container">
                    <div class="row">
                        {!!BrandLogo && (
                            <div class="col col-md-2">
                                <img src={BrandLogo} width="100%" height="100%" alt="Logo" />
                            </div>
                        )}
                        <div class="col col-md-10">
                            {!!FooterItems && (
                                <>
                                    {renderFooterItems()}
                                </>
                            )}
                        </div>
                    </div>
                    <div class="copyright">
                        &copy; Copyright <strong>{BrandName}</strong>. All Rights Reserved.
                    </div>
                    {!!BrandCredits && (
                        <div class="credits">
                            <HTML.Tag value={BrandCredits} have_html={true} />
                        </div>
                    )}
                </div>
            </footer>
        </>
    );
}

export default Footer;
