import React, { useState, useRef, useLayoutEffect } from '/node_modules/react';
import styled from '/node_modules/styled-components';
import { HTML } from '@nm/@numbers-framework/frontend-react';
import { InternalizationGlobal, loc, Loc } from '/src/Numbers/Internalization.jsx';
import { RequestAPIPost } from '/src/Numbers/Request.ts';
// import tailwind 4 via 2 helpers
import '/src/Numbers/view_tailwind.css';
import '/src/tailwind.css';
// jquery
import $ from '/node_modules/jquery';

const TitleLinkOne = styled.a`
    font-size: 1em;
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    &:hover {
        text-decoration: underline !important;
    }
`;

const TitleLinkIcon = styled.span`
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
`;

const TitleLinkCopied = styled.span`
    color: green;
`;

const TitleListHolder = styled.div`
    position: absolute;
    width: 24em;
    min-height: 7em;
    border: 1px solid #000;
    color: #000;
    background-color: #f5f5f5;
    z-index: 5000000;
    overflow-y: hidden;
    padding: 1em;
`;

function Title({ props, loaded }: any) {
    const {
        title: TitleWithIcon,
        authorized: Authorized,
        request_uri: RequestURI,
        full_url: FullURL,
        name_only: NameOnly,
        resource_id: ResourceID,
        icon: Icon,
    } = props;

    const {
        Internalization,
    } = loaded;

    const [copied, setCoppied] = useState(false);
    const [bookmark, setBookmark] = useState(false);
    const titleListHolderRef = useRef(null);
    const titleListNameRef = useRef(null);
    const titleListURLRef = useRef(null);

    InternalizationGlobal.Groups = Internalization.Groups;
    InternalizationGlobal.Settings = Internalization.Settings;

    const copyURLHandler = () => {
        navigator.clipboard.writeText(FullURL);
        setCoppied(true);
    };

    const addBookmarkHandler = () => {
        setBookmark(!bookmark);
    };

    const addFeedbackHandler = () => {
        window.location.href = '/Numbers/Documentation/Feedback/Controller/Feedback/_Edit?f8_feedback_controller_name=' + NameOnly;
    };

    const formAddBookmarkSubmit = () => {
        let result = RequestAPIPost('/API/V1/UM/Favorites/_FavoriteURL', {
            um_usrresfavorite_name: titleListNameRef.current.value ? titleListNameRef.current.value : NameOnly,
            um_usrresfavorite_icon: Icon,
            um_usrresfavorite_url: titleListURLRef.current.value ? titleListURLRef.current.value : FullURL,
            um_usrresfavorite_folder: 'General',
            um_usrresfavorite_resource_id: ResourceID,
        });
        if (result.success) {
            setBookmark(false);
        }
    };

    return (
        <>
            <div class="title">
                <div class="row">
                    <div class="col col-lg-6 tw:float-left">
                        <h3 class="page_title">
                            <HTML.Tag value={TitleWithIcon} have_html={true} />
                        </h3>
                    </div>
                    <div class="col col-lg-6 tw:float-left">
                        <TitleLinkOne
                            href={void(0)}
                            onClick={() => copyURLHandler()}
                            className="tw:float-right"
                        >
                            <TitleLinkIcon>
                                <HTML.Icon type="material-symbols-outlined regular link" />
                            </TitleLinkIcon>
                            {' '}
                            {loc('NF.Form.CopyURL', 'Copy URL')}
                            {copied && (
                                <>
                                    {' '}
                                    <TitleLinkCopied>
                                        <Loc lkey="NF.Form.Copied" ltext="Copied!" />
                                    </TitleLinkCopied>
                                </>
                            )}
                        </TitleLinkOne>
                        {' '}
                        {Authorized && (
                            <>
                                <TitleLinkOne
                                    href={void(0)}
                                    onClick={() => addBookmarkHandler()}
                                    className="tw:float-right"
                                >
                                    <TitleLinkIcon>
                                        <HTML.Icon type="material-symbols-outlined regular bookmark_add" />
                                    </TitleLinkIcon>
                                    {' '}
                                    {loc('NF.Form.AddBookmark', 'Add Bookmark')}
                                    {bookmark && (
                                        <>
                                            <TitleListHolder ref={titleListHolderRef}>
                                                <HTML.Form>
                                                    <HTML.Label for="nf_bookmark_name">{loc('NF.Form.Name', 'Name')}:</HTML.Label>
                                                    <HTML.Input ref={titleListNameRef} className="form-control" name="nf_bookmark_name" id="nf_bookmark_name" value={NameOnly} />
                                                    <HTML.Label for="nf_bookmark_url">{loc('NF.Form.URL', 'URL')}:</HTML.Label>
                                                    <HTML.Input ref={titleListURLRef} className="form-control" name="nf_bookmark_url" id="nf_bookmark_url" value={FullURL} />
                                                    <table>
                                                        <tr>
                                                            <td width="50%">
                                                                <HTML.Button className="tw:float-left" onClick={() => formAddBookmarkSubmit()} input_type="submit" type="primary" name="nf_bookmark_submit" value={loc('NF.Form.Submit', 'Submit')} />
                                                            </td>
                                                            <td width="50%" align="right">
                                                                <HTML.Button className="tw:float-right" onClick={() => setBookmark(false)} input_type="submit" type="secondary" name="nf_bookmark_cancel" value={loc('NF.Form.Cancel', 'Cancel')} />
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </HTML.Form>
                                            </TitleListHolder>
                                        </>
                                    )}
                                </TitleLinkOne>
                            </>
                        )}
                        {Authorized && (
                            <>
                                <TitleLinkOne
                                    href={void(0)}
                                    onClick={() => addFeedbackHandler()}
                                    className="tw:float-right"
                                >
                                    <TitleLinkIcon>
                                        <HTML.Icon type="fa-solid fa-person-chalkboard" />
                                    </TitleLinkIcon>
                                    {' '}
                                    {loc('NF.Form.Feedback', 'Feedback')}
                                </TitleLinkOne>
                            </>
                        )}
                    </div>
                </div>
            </div>
        </>
    );
}

export default Title;
