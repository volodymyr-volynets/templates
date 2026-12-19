import React, { useState, useRef, useEffect } from '/node_modules/react';
import styled from '/node_modules/styled-components';
import { HTML } from '@nm/@numbers-framework/frontend-react';
import { InternalizationGlobal, loc, Loc, decode_html_entity, setI18nGroupId } from '/src/Numbers/Internalization.jsx';
import { array_merge_hard_objects, array_append_key_value, array_group_by_column } from '/src/Numbers/Functions.js';
import { WebStorageGetSessionItem, WebStorageSetSessionItem, WebStorageGetItem } from '/src/Numbers/WebStorage.jsx';
import { Avatar } from '/src/Numbers/Avatar.jsx';
import { IconWithBadge } from '/src/Numbers/IconWithBadge.jsx';
import { RequestAppURL, RequestApiURL, RequestAPIRawPost, RequestAPIPost, RequestRedirect, RequestWebPost } from '/src/Numbers/Request.ts';
import SpinningVerbComponent from '/src/Numbers/AI/SpinningVerbComponent.jsx';
import '/src/Numbers/custom.css';
// import tailwind 4 via 2 helpers
import '/src/Numbers/view_tailwind.css';
import '/src/tailwind.css';

const MenuListIcon = styled.span`
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    height: 2.5em !important;
`;

const MenuListCloseIcon = styled.span`
    font-size: 1em;
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    padding: 0.25em !important;
`;

const MenuListHolder = styled.div`
    position: absolute;
    width: 42em;
    min-height: 50vh;
    border: 1px solid #000;
    color: #000;
    background-color: #f5f5f5;
    z-index: 32000;
    overflow-y: hidden;
`;

const MenuListBoxHolder = styled.div`
    position: absolute;
    min-height: 50vh;
    border: 1px solid #000;
    color: #000;
    background-color: #f5f5f5;
    z-index: 32000;
    overflow-y: hidden;
`;

const MenuSearchBoxHolder = styled.div`
    position: absolute;
    min-height: 50vh;
    border: 1px solid #000;
    color: #000;
    background-color: #f5f5f5;
    z-index: 32000;
    overflow-y: hidden;
`;

const MenuSearchHolder = styled.div`
    width: 100%;
    position: relative;
`;

const MenuSeachBackground = styled.div`
    margin-top: 0.5em;
    margin-left: 0.5em;
    position: absolute;
    z-index: 32100;
`;

const MenuSeachInput = styled.input`
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 3px;
    background: rgba(255, 255, 255, 0.15);
    width: 100%;
    height: 2.5em;
    padding-left: 2em;
    z-index: 33000;
    font-size: 1em;
    vertical-align: middle;
    &:hover {
        border: 1px solid white;
    }
`;

const MenuListAllItemsHolderOne = styled.div`
    font-size: 1em;
    color: grey !important;
`;

const MenuListAllItemsOne = styled.a`
    font-size: 1em;
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    color: grey !important;
    text-align: left;
    /*
    &:hover {
        text-decoration: underline !important;
    }
    */
`;

const MenuListAllItemsNewWindow = styled.a`
    font-size: 1em;
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    color: grey !important;
    text-align: left;
`;

const MenuListAllItemsDiv = styled.div`
    font-size: 1em;
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    color: grey !important;
    text-align: left;
    padding: 0.375rem 0.75rem;
`;

const MenuListAllItemsBold = styled.a`
    font-size: 1em;
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    color: grey !important;
    text-decoration: none;
    font-weight: bold;
    text-align: left;
    &:hover {
        text-decoration: underline !important;
    }
`;

const MenuListAllItemsAgo = styled.div`
    font-size: 0.75em;
    color: grey !important;
    padding-left: 2em;
`;

const MenuListAllItemsDivUL = styled.ul`
    font-size: 1em;
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    color: grey !important;
    padding: 0 !important;
    padding-left: 2em !important;
    margin: 0 !important;
`;

// content: "□";
// content: "●";
// content: "◿";
const MenuListAllItemsUl = styled.ul`
    font-size: 1em;
    vertical-align: middle;
    cursor: hand;
    cursor: pointer;
    color: grey !important;
    padding: 0 !important;
    .numbers_menu_level_1 {
        list-style-type: circle;
    }
    .numbers_menu_level_2 {
        padding-left: 1em !important;
        list-style-type: none;
        list-style-position: inside;
    }
    .numbers_menu_level_2 li::marker {
        padding: 0;
        margin: 0;
        display: list-item;
    }
    .numbers_menu_level_3 {
        padding-left: 2em !important;
        list-style-type: none;
        list-style-position: inside;
    }
    .numbers_menu_level_3 li::marker {
        padding: 0;
        margin: 0;
        display: list-item;
    }
    .numbers_menu_level_4 {
        padding-left: 3em !important;
        list-style-type: none;
        list-style-position: inside;
    }
    .numbers_menu_level_4 li::marker {
        padding: 0;
        margin: 0;
        display: list-item;
    }
`;

const MenuListAllItemsOneItemHolder = styled.div`
    overflow: -moz-scrollbars-vertical;
    overflow-y: scroll;
    scrollbar-gutter: stable;
    height: 100%;
`;

const MenuLink = styled.a`
    vertical-align: middle;
    color: white;
    text-decoration: underline;
    padding-left: 0.5em;
    padding-right: 0.5em;
    &:hover {
        color: grey;
    }
`;

const MenuLinkAvatar = styled.a`
    vertical-align: middle;
    color: white;
    text-decoration: none;
    &:hover {
        color: grey;
    }
`;

const MenuLinkLanguage = styled.a`
    cursor: pointer;
    cursor: hand;
    vertical-align: middle;
    color: white;
    text-decoration: none;
    padding-left: 1em;
    padding-right: 1em;
    &:hover {
        color: grey;
    }
`;

const MenuLinkAlerts = styled.a`
    cursor: pointer;
    cursor: hand;
    vertical-align: middle;
    color: white;
    text-decoration: none;
    padding-left: 1em;
    padding-right: 1em;
    &:hover {
        color: grey;
    }
    padding-left: 1.5em;
    padding-right: 1.5em;
`;

const SmallMenuDiv = styled.div`
    position: absolute;
    width: 15em;
    z-index: 32100;
    border: 1px solid #000;
    color: #000;
    background-color: #f5f5f5;
`;

const SmallMenuDivRow = styled.tr`
    padding: 0.15em;
    cursor: pointer;
    cursor: hand;
    &:hover {
        color: black;
        background-color: #f0f0f0;
    }
`;

const MenuListScrollable = styled.div`
    overflow-y: scroll;
`;

const SmallMenuUserAvatar = ({ name }) => {
    return (
        <SmallMenuDiv>
            <table width="100%">
                <tr>
                    <td align="center" valign="middle">
                        <br />
                        <Avatar name={name} />
                    </td>
                </tr>
                <tr>
                    <td align="center" valign="middle">
                        {name}
                    </td>
                </tr>
                <tr>
                    <td><hr class="tw:m-0" /></td>
                </tr>
                <tr>
                    <td>
                        <MenuListAllItemsOne className="btn btn-link" href="/Numbers/Users/Users/Controller/Account/Profile">
                            <HTML.Icon tag="i" type=" far fa-user" /> <Loc lkey="NF.System.Profile" ltext="Profile" />
                        </MenuListAllItemsOne>
                    </td>
                </tr>
                <tr>
                    <td><hr class="tw:m-0" /></td>
                </tr>
                <tr>
                    <td>
                        <MenuListAllItemsOne className="btn btn-link" href="/Numbers/Users/Users/Controller/Logout">
                            <HTML.Icon tag="i" type="fas fa-sign-out-alt" /> <Loc lkey="NF.System.SignOut" ltext="Sign Out" />
                        </MenuListAllItemsOne>
                    </td>
                </tr>
            </table>
        </SmallMenuDiv>
    );
};

const SmallMenuLanguageBar = () => {
    const groupID = parseInt(WebStorageGetItem('i18n_group_id'));
    return (
        <SmallMenuDiv>
            <table width="100%">
                {Object.values(InternalizationGlobal.Groups).map((group) => {
                    return (
                        <>
                            <SmallMenuDivRow onClick={() => {
                                setI18nGroupId(group.id, true);
                            }}>
                                <td width="15%" align="center">
                                    <b>{group.language_code}</b>
                                </td>
                                <td width="10%" align="center">|</td>
                                <td width="60%" align="left">
                                    {group.native_name}
                                </td>
                                <td width="10%" align="center">
                                    {parseInt(group.id) == groupID && <HTML.Icon tag="i" type="fas fa-check" />}
                                </td>
                            </SmallMenuDivRow>
                        </>
                    );
                })}
            </table>
        </SmallMenuDiv>
    );
};

const SmallSearchTypeBar = ({ options, change }) => {
    return (
        <SmallMenuDiv>
            <table width="100%">
                <SmallMenuDivRow onClick={() => {
                    change(null);
                }}>
                    <td width="100%" align="left">
                        <HTML.Icon class="tw:text-grey-600" type="material-symbols-outlined bold search" /> <Loc lkey="NF.Form.Search" ltext="Search" />
                    </td>
                </SmallMenuDivRow>
                {Object.values(options).map((item) => {
                    return (
                        <>
                            <SmallMenuDivRow onClick={() => {
                                change(item);
                            }}>
                                <td width="100%" align="left">
                                    <HTML.Icon tag="i" type={item.icon} /> {item.name}
                                </td>
                            </SmallMenuDivRow>
                        </>
                    );
                })}
            </table>
        </SmallMenuDiv>
    );
};

function OptionsGeneratorRenderer({ url }: any) {
    const [htmlContent, setHtmlContent] = useState('Loading...');

    useEffect(() => {
        RequestWebPost(url, {}).then((data: any) => setHtmlContent(data));
    }, [url]);

    return (
        <HTML.Tag value={htmlContent} have_html={true} />
    );
}

function SearchTypeDescriptionRenderer({ url, params, change, paste }: any) {
    const [data, setData] = useState({
        success: false,
        error: [],
        columns: [],
        title: '',
    });

    useEffect(() => {
        RequestWebPost(url, params).then((data2: any) => setData(JSON.parse(data2)));
    }, [url, params]);

    return (
        <>
            {data.error && (
                <>
                    {data.error.map((item: any, index: any) => {
                        return (
                            <>
                                <div class="text-danger">{item}</div>
                            </>
                        );
                    })}
                </>
            )}
            {data.title && (
                <h5>{data.title}</h5>
            )}
            {data.columns && (
                <>
                    {Object.values(data.columns).map((item: any) => {
                        return (
                            <>
                                <MenuListAllItemsOne
                                    href={void(0)}
                                    onClick={() => change(item)}
                                >
                                    {'['}{item}{']'}
                                </MenuListAllItemsOne>
                                {', '}
                            </>
                        );
                    })}
                </>
            )}
            {data.success && (
                <>
                    <hr />
                    <MenuListAllItemsBold
                        href={void(0)}
                        onClick={() => paste()}
                    >
                        <HTML.Icon tag="i" type="fa-regular fa-clipboard" />{' '}<Loc lkey="NF.Form.PasteFromClipboard" ltext="Paste From Clipboard" />
                    </MenuListAllItemsBold>
                </>
            )}
        </>
    );
}

function SearchTypeMenuSearchesRAGRenderer({ url, params, change, paste }: any) {
    const [data, setData] = useState({
        success: false,
        error: [],
        html: null,
    });
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        RequestWebPost(url, params).then((data2: any) => {
            setData(JSON.parse(data2));
            setLoading(false);
        });
    }, [url, params]);

    return (
        <>
            {loading && (
                <>
                    <SpinningVerbComponent
                        type={'is_text'}
                        duration={5000}
                        category={false}
                    />
                </>
            )}
            {data.error && (
                <>
                    {data.error.map((item: any, index: any) => {
                        return (
                            <>
                                <div class="text-danger">{item}</div>
                            </>
                        );
                    })}
                </>
            )}
            {data.html && (
                <>
                    <hr />
                    <HTML.Tag
                        value={data.html}
                        have_html={true}
                        class="nf_menu_rag_seraches_div_holder"
                    />
                </>
            )}
        </>
    );
}

function SearchTypedTableRenderer({ url, params }: any) {
    const [data, setData] = useState({
        success: false,
        error: [],
        html: '',
    });

    useEffect(() => {
        RequestWebPost(url, params).then((data2: any) => setData(JSON.parse(data2)));
    }, [url, params]);

    return (
        <>
            {data.success && (
                <>
                    <HTML.Tag value={data.html} have_html={true} />
                </>
            )}
        </>
    );
}

function Menu({ props, loaded }: any) {
    const {
        all_items: AllItems,
        all_visited: AllVisited,
        all_favorites: AllFavorites,
        quick_actions: QuickActions,
        authorized: Authorized,
        brand_logo: BrandLogo,
        default_login_page: DefaultLoginPage,
        menu_searches: MenuSearches,
        right_rail: RightRail,
    } = props;

    const {
        Internalization,
        Users,
    } = loaded;

    InternalizationGlobal.Groups = Internalization.Groups;
    InternalizationGlobal.Settings = Internalization.Settings;

    const User = Users.Settings;

    const [menuOpened, setMenuOpened] = useState(false);
    const [searchOpened, setSearchOpened] = useState(false);
    const [searchInputValue, setSearchInputValue] = useState(WebStorageGetSessionItem('NF_Menu_SearchInputValue') ?? '');
    const [searchInputTyping, setSearchInputTyping] = useState(false);
    const [searchType, setSearchType] = useState(WebStorageGetSessionItem('NF_Menu_SearchType') ?? '');
    const [searchOpenedType, setSearchOpenedType] = useState(false);
    const searchInputRef = useRef(null);
    const [menuInEnglish, setMenuInEnglish] = useState(false);
    const [menuOptionChosen, setMenuOptionChosen] = useState(null);
    const menuListIconRef = useRef(null);
    const menuListHolderRef = useRef(null);
    const searchListHolderRef = useRef(null);
    const menuGeneralItemsRef = useRef(null);
    const [menuWindowWidth, setMenuWindowWidth] = useState(600);
    const [isMobile, setIsMobile] = useState(false);
    const [menuListHolderHeight, setMenuListHolderHeight] = useState(null);
    const [menuListScrollableHeight, setMenuListScrollableHeight] = useState(null);
    const [menuChosen, setMenuChosen] = useState('All_Items');
    const [initialsOpened, setInitialsOpened] = useState(false);
    const [languageOpened, setLanguageOpened] = useState(false);

    // alerts
    const [alertList, setAlertList] = useState([]);
    const [alertTotal, setAlertTotal] = useState(0);
    const [alertOpened, setAlertOpened] = useState(false);
    const alertHolderRef = useRef(null);

    const queryForNewAlerts = async () => {
        // we are not making queries if we are not authorized
        if (!Authorized) {
            return;
        }
        // query
        let result = await RequestAPIPost('/API/V1/UM/Alerts/_GetAlerts', {
            um_usralert_um_user_id: User['id'],
            um_usralert_inactive: 0,
        });
        if (result?.success) {
            setAlertList(result.data);
            setAlertTotal(result.data.length);
        } else if (result?.http_status_code == 401 && DefaultLoginPage) {
            // todo: fix here!!!
            //window.location.href = DefaultLoginPage;
        }
    };

    // initial calls to update everything
    useEffect(() => {

        function handleResize() {
            const { innerWidth: screenWidth, innerHeight: screenHeight } = window;
            setMenuWindowWidth(screenWidth);
            if (screenWidth < 600) {
                setIsMobile(true);
            } else {
                setIsMobile(false);
            }
        }
        window.addEventListener('resize', handleResize);
        handleResize();

        // we only allow search for Authorized users
        if (!Authorized) {
            if (searchType) {
                setSearchInputValue('');
            }
            setSearchType(null);
        }

        // initial update
        queryForNewAlerts();

        // query API every 15 seconds if we have updates
        const interval = setInterval(() => {
            queryForNewAlerts();
        }, 15000);

        return () => {
            // disable interval
            clearInterval(interval);
            // remove listener
            window.removeEventListener('resize', handleResize);
        }
    }, []);

    useEffect(() => {
        const { top, height } = menuListIconRef.current.getBoundingClientRect();
        const { innerWidth: screenWidth, innerHeight: screenHeight } = window;
        const newHeight = screenHeight - (top + height) - 5;
        setMenuListHolderHeight(newHeight);
        if (menuGeneralItemsRef.current) {
            const { height: height2 } = menuGeneralItemsRef.current.getBoundingClientRect();
            setMenuListScrollableHeight(newHeight - height2 - 20);
        } else {
            setMenuListScrollableHeight(newHeight - 250);
        }
    }, [menuListIconRef.current, menuGeneralItemsRef.current]);

    const searchOnKeyup = (event) => {
        setSearchInputValue(event.target.value);
        setSearchInputTyping(true);
    };

    useEffect(() => {
        let timeout: any;

        if (searchInputTyping) {
            timeout = setTimeout(() => {
                setSearchInputTyping(false);
                WebStorageSetSessionItem('NF_Menu_SearchInputValue', searchInputValue);
                WebStorageSetSessionItem('NF_Menu_SearchType', searchType);
            }, 1000);
        }

        return () => clearTimeout(timeout);
    }, [searchInputTyping, searchInputValue, searchType]);

    const handleSearchInputChange = (event) => {
        setSearchInputValue(event.target.value);
        setSearchInputTyping(true);
    };

    const generateSearchListingAll = (mergedObj: any, keyword_string: String, parent_prefix: String) => {
        let result = [];
        let keywords = keyword_string.split(' ');
        if (parent_prefix.length > 0) {
            parent_prefix = parent_prefix + '::';
        }
        for (let key in mergedObj) {
            let comparison_result = generateSearchListingOneItem(mergedObj[key], keywords);
            if (comparison_result > 0) {
                const level = parent_prefix.split('::').length - 1;
                comparison_result = comparison_result + 1/level;
                result.push({__key: parent_prefix + key, ...mergedObj[key], weight: comparison_result} as never);
            }
            if (mergedObj[key]['options']) {
                const options_result = generateSearchListingAll(mergedObj[key]['options'], keyword_string, parent_prefix + key);
                if (options_result.length > 0) {
                    result = result.concat(options_result);
                }
            }
        }
        return result;
    };

    const generateSearchListingOneItem = (item: any, keywords: any) => {
        let result = 0;
        const all_properties = [['name', 'name_loc'], ['title', 'title_loc'], ['module_abbreviation', 'module_code']];
        for (let i in all_properties) {
            let found = false;
            for (let n in all_properties[i]) {
                if (item[all_properties[i][n]]) {
                    if (typeof item[all_properties[i][n]] === 'string') {
                        for (let j in keywords) {
                            if (item[all_properties[i][n]].toLowerCase().includes(keywords[j].toLowerCase())) {
                                if (!found) {
                                    result++;
                                }
                                found = true;
                            }
                        }
                    }
                }
            }
        }
        return result;
    };

    const renderSearch = () => {
        // regular search in menu items
        if (!searchInputTyping && searchInputValue.length >= 2) {
            const mergedObjects = array_merge_hard_objects(
                array_append_key_value(AllItems, 'priority', 1000),
                array_append_key_value(QuickActions, 'priority', 2000),
                array_append_key_value(AllVisited, 'priority', 3000),
                array_append_key_value(AllFavorites, 'priority', 4000)
            );
            const searched = generateSearchListingAll(mergedObjects, searchInputValue, '');
            let sorted = Object.values(searched).sort((a, b) => ((a.priority + a.weight) - (b.priority + b.weight))).map(item => {
                if (item['url'] && item['__menu_id'] && item['url'].search(/__menu_id/) == -1) {
                    item['url']+= (item['url'].search(/\?/) == -1 ? '?' : '&') + '__menu_id=' + item['__menu_id'];
                } else if (!item['url']) {
                    item['url'] = '';
                }
                return item;
            });
            sorted = Object.values(array_group_by_column(sorted, 'url'));
            const listItems = sorted.map(outer => {
                const item = outer[0];
                let icon = item['icon'] ? (item['icon'] + ' ') : null;
                if (icon) {
                    icon = <HTML.Icon tag="i" type={icon} />;
                }
                let name = '';
                let ago = '';
                let title = '';
                let visit_counter = '';
                if (menuInEnglish) {
                    name = decode_html_entity(item['name']) + ' (' + item['module_abbreviation'] + ')';
                    if (item['updated_ago']) {
                        ago = item['updated_ago'];
                    }
                    title = item['title'] ? decode_html_entity(item['title']) : null;
                    visit_counter = item['visit_counter'];
                } else {
                    name = decode_html_entity(item['name_loc']) + ' (' + item['module_abbreviation'] + ')';
                    if (item['updated_ago']) {
                        ago = item['updated_ago_loc'];
                    }
                    title = item['title_loc'] ? decode_html_entity(item['title_loc']) : null;
                    visit_counter = item['visit_counter_loc'];
                }
                let href = void(0);
                if (item['root']) {
                    href = '/Numbers/Users/Users/Controller/Helper/Menu?menu_option_chosen=' + encodeURIComponent(item.__key);
                } else if (item['url']) {
                    // todo: add menu #
                    href = item['url'];
                    if (item['__menu_id'] && href.search(/__menu_id/) == -1) {
                        href+= (href.search(/\?/) == -1 ? '?' : '&') + '__menu_id=' + item['__menu_id'];
                    }
                }
                return (
                    <>
                        <MenuListAllItemsHolderOne>
                            <MenuListAllItemsOne className="btn btn-link" href={href}>
                                {icon} {name}
                            </MenuListAllItemsOne>
                            {title && <MenuListAllItemsAgo>{title}</MenuListAllItemsAgo>}
                            {ago && <MenuListAllItemsAgo>
                                {visit_counter} {' - '} {ago}
                            </MenuListAllItemsAgo>}
                        </MenuListAllItemsHolderOne>
                    </>
                );
            });
            return (
                <>
                    {listItems}
                    {/* A/I Assisted search */}
                    <SearchTypeMenuSearchesRAGRenderer
                        url="/Numbers/Backend/System/Modules/Controller/MenuSearches/_MenuSearchesRAG"
                        params={{
                            query: searchInputValue,
                            maximum_records: 10,
                        }}
                    />
                </>
            );
        }
        if (searchInputValue.length == 0) {
            return <></>;
        } else {
            return (
                <>
                    <Loc lkey="NF.Form.SearchingForValue" ltext="Searching for {value}..." loptions={{value: searchInputValue}} />
                </>
            );
        }
    };

    const renderTypedSearch = () => {
        const tempSearch = searchInputValue.split('] = ')[1] ?? '';
        // search
        if (!searchInputTyping && tempSearch.length >= 1) {
            return (
                <>
                    <SearchTypedTableRenderer
                        url="/Numbers/Backend/System/Modules/Controller/MenuSearches/_Index"
                        params={{
                            sm_menusearch_code: searchType['code'],
                            search_text: searchInputValue
                        }}
                    />
                </>
            );
        }
        if (tempSearch.length == 0) {
            return <></>;
        } else {
            return (
                <>
                    <Loc lkey="NF.Form.SearchingForValue" ltext="Searching for {value}..." loptions={{value: tempSearch}} />
                </>
            );
        }
    };

    const toggleMenu = (show: boolean) => {
        setMenuOpened(show);
    };

    const renderMenuChosenTitle = () => {
        // if we want recently visited
        if (menuChosen == 'Recently_Visited') {
            return (
                <MenuListAllItemsBold className="btn btn-link" href={void(0)}>
                    <Loc lkey="NF.System.RecentlyVisited" ltext="Recently Visited" />
                </MenuListAllItemsBold>
            );
        }
        // quick actions
        if (menuChosen == 'Quick_Actions') {
            if (menuOptionChosen) {
                let icon = QuickActions[menuOptionChosen]['icon'] ? (QuickActions[menuOptionChosen]['icon'] + ' ') : null;
                if (icon) {
                    icon = <HTML.Icon tag="i" type={icon} />;
                }
                let name = '';
                if (menuInEnglish) {
                    name = decode_html_entity(QuickActions[menuOptionChosen]['name']);
                } else {
                    name = decode_html_entity(QuickActions[menuOptionChosen]['name_loc']);
                }
                let href = '/Numbers/Users/Users/Controller/Helper/Menu?menu_option_chosen=' + encodeURIComponent(menuOptionChosen);
                return (
                    <MenuListAllItemsBold className="btn btn-link" href={href}>
                        {icon} {name}
                    </MenuListAllItemsBold>
                );
            } else {
                return (
                    <MenuListAllItemsBold className="btn btn-link" href={void(0)}>
                        <Loc lkey="NF.Form.QuickActions" ltext="Quick Actions" />
                    </MenuListAllItemsBold>
                );
            }
        }
        // favorites
        if (menuChosen == 'Favorites') {
            return (
                <MenuListAllItemsBold className="btn btn-link" href={void(0)}>
                    <Loc lkey="NF.System.Favorites" ltext="Favorites" />
                </MenuListAllItemsBold>
            );
        }
        // if we choose item
        if (menuChosen == 'All_Items' && menuOptionChosen) {
            let icon = AllItems[menuOptionChosen]['icon'] ? (AllItems[menuOptionChosen]['icon'] + ' ') : null;
            if (icon) {
                icon = <HTML.Icon tag="i" type={icon} />;
            }
            let name = '';
            if (menuInEnglish) {
                name = decode_html_entity(AllItems[menuOptionChosen]['name']);
            } else {
                name = decode_html_entity(AllItems[menuOptionChosen]['name_loc']);
            }
            let href = '/Numbers/Users/Users/Controller/Helper/Menu?menu_option_chosen=' + encodeURIComponent(menuOptionChosen);
            return (
                <>
                    <MenuListAllItemsBold className="btn btn-link" href={href}>
                        {icon} {name}
                    </MenuListAllItemsBold>
                    <MenuListAllItemsNewWindow href={href} target="_blank">
                        <HTML.Icon tag="i" type="material-symbols-outlined light open_in_new" />
                    </MenuListAllItemsNewWindow>
                </>
            );
        } else if (menuChosen == 'All_Items') {
            return (
                <MenuListAllItemsBold className="btn btn-link" href={void(0)}>
                    <Loc lkey="NF.System.AllItems" ltext="All Items" />
                </MenuListAllItemsBold>
            );
        }
        return menuChosen;
    };

    const renderMenuRecentlyVisited = () => {
        const sorted = Object.values(AllVisited).sort((a, b) => (new Date(b.updated) - new Date(a.updated)));
        const listItems = sorted.map(item => {
            let icon = item['icon'] ? (item['icon'] + ' ') : null;
            if (icon) {
                icon = <HTML.Icon tag="i" type={icon} />;
            }
            let name = '';
            let ago = '';
            let title = '';
            let visit_counter = '';
            if (menuInEnglish) {
                name = decode_html_entity(item['name']) + ' (' + item['module_abbreviation'] + ')';
                ago = item['updated_ago'];
                title = item['title'] ? decode_html_entity(item['title']) : null;
                visit_counter = item['visit_counter'];
            } else {
                name = decode_html_entity(item['name_loc']) + ' (' + item['module_abbreviation'] + ')';
                ago = item['updated_ago_loc'];
                title = item['title_loc'] ? decode_html_entity(item['title_loc']) : null;
                visit_counter = item['visit_counter_loc'];
            }
            let href = void(0);
            if (item['url']) {
                href = item['url'];
            }
            return (
                <>
                    <MenuListAllItemsHolderOne>
                        <MenuListAllItemsOne className="btn btn-link" href={href}>
                            {icon} {name}
                        </MenuListAllItemsOne>
                        {title && <MenuListAllItemsAgo>{title}</MenuListAllItemsAgo>}
                        <MenuListAllItemsAgo>
                            {visit_counter} {' - '} {ago}
                        </MenuListAllItemsAgo>
                    </MenuListAllItemsHolderOne>
                </>
            );
        });
        return (
            <>
                {listItems}
            </>
        );
    };

    const renderMenuFavorites = () => {
        const sorted = Object.values(AllFavorites).sort((a, b) => (new Date(b.inserted) - new Date(a.inserted)));
        const listItems = sorted.map(item => {
            let icon = item['icon'] ? (item['icon'] + ' ') : null;
            if (icon) {
                icon = <HTML.Icon tag="i" type={icon} />;
            }
            let name = decode_html_entity(item['name']);
            let ago = '';
            if (menuInEnglish) {
                ago = item['inserted_ago'];
            } else {
                ago = item['inserted_ago_loc'];
            }
            let href = void(0);
            if (item['url']) {
                href = item['url'];
            }
            return (
                <>
                    <MenuListAllItemsHolderOne>
                        <MenuListAllItemsOne className="btn btn-link" href={href}>
                            {icon} {name}
                        </MenuListAllItemsOne>
                        <MenuListAllItemsAgo>
                            <Loc lkey="NF.Form.Saved" ltext="Saved" /> {' - '} {ago}
                        </MenuListAllItemsAgo>
                    </MenuListAllItemsHolderOne>
                </>
            );
        });
        return (
            <>
                {listItems}
            </>
        );
    };

    const appendMenuGroupNames = (items: any) => {
        const grouped = items.filter(function(item: any) {
            return typeof item['menu_group_names'] != 'undefined' && Object.keys(item['menu_group_names']).length > 0;
        });
        const opposite = items.filter(function(item: any) {
            return typeof item['menu_group_names'] == 'undefined';
        });
        console.log(grouped);
        // if no menu groups
        if (grouped.length == 0) {
            return items;
        }
        // add menu group names
        var new_items: any = {};
        for (let i in grouped) {
            for (let j in grouped[i]['menu_group_names']) {
                if (typeof new_items[j] == 'undefined') {
                    new_items[j] = grouped[i]['menu_group_names'][j];
                    new_items[j]['options'] = [];
                    new_items[j]['is_menu_group_name'] = true;
                }
                new_items[j]['options'].push(grouped[i]);
            }
        }
        new_items = Object.values(new_items);
        return [...opposite, ...new_items];
    };

    const renderMenuAllItemsOneItem = (item: any, name: any, icon: any, menuChosen: any) => {
        return (
            <>
                <MenuListAllItemsOne className="btn btn-link" href={void(0)} onClick={() => {
                    setMenuChosen(menuChosen);
                    setMenuOptionChosen(item['name'].replace(/&amp;/g, "&"));
                }}>
                    {icon} {name}
                </MenuListAllItemsOne>
                {!!item['url'] && (
                    <MenuListAllItemsNewWindow href={item['url']} target="_blank">
                        <HTML.Icon tag="i" type="material-symbols-outlined light open_in_new" />
                    </MenuListAllItemsNewWindow>
                )}
                <br />
            </>
        );
    };

    const renderMenuAllItems = () => {
        let sorted = [];
        if (menuInEnglish) {
            if (menuChosen == 'Quick_Actions') {
                sorted = Object.values(QuickActions).sort((a, b) => a.name.localeCompare(b.name));
            } else {
                const items = appendMenuGroupNames(Object.values(AllItems));
                sorted = items.sort((a, b) => a.name.localeCompare(b.name));
            }
        } else {
            if (menuChosen == 'Quick_Actions') {
                sorted = Object.values(QuickActions).sort((a, b) => a.name_loc.localeCompare(b.name_loc));
            } else {
                const items = appendMenuGroupNames(Object.values(AllItems));
                sorted = items.sort((a, b) => a.name_loc.localeCompare(b.name_loc));
            }
        }
        const listItems = sorted.map(item => {
            let icon = item['icon'] ? (item['icon'] + ' ') : null;
            if (icon) {
                icon = <HTML.Icon tag="i" type={icon} />;
            }
            let name = '';
            if (menuInEnglish) {
                name = decode_html_entity(item['name']);
            } else {
                name = decode_html_entity(item['name_loc']);
            }
            if (item['is_menu_group_name']) {
                const listItemGroup = item['options'].map((item2, index, row) => {
                    let icon2 = item2['icon'] ? (item2['icon'] + ' ') : null;
                    if (icon2) {
                        icon2 = <HTML.Icon tag="i" type={icon2} />;
                    }
                    let name2 = '';
                    if (menuInEnglish) {
                        name2 = decode_html_entity(item2['name']);
                    } else {
                        name2 = decode_html_entity(item2['name_loc']);
                    }
                    return (
                        <>
                            <li>
                                <MenuListAllItemsOne className="btn btn-link" href={void(0)} onClick={() => {
                                    setMenuChosen(menuChosen);
                                    setMenuOptionChosen(item2['name'].replace(/&amp;/g, "&"));
                                }}>
                                    {icon2} {name2}
                                </MenuListAllItemsOne>
                            </li>
                        </>
                    );
                });
                return (
                    <>
                        <MenuListAllItemsDiv>
                            {icon} {name}
                        </MenuListAllItemsDiv>
                        <MenuListAllItemsDivUL>
                            {listItemGroup}
                        </MenuListAllItemsDivUL>
                    </>
                );
            }
            return renderMenuAllItemsOneItem(item, name, icon, menuChosen, '');
        });
        return (
            <>
                <MenuListScrollable style={{height: menuListScrollableHeight + 'px', overflowY: 'scroll'}}>
                    {listItems}
                </MenuListScrollable>
            </>
        );
    };

    const renderMenuOneItem = () => {
        if (!menuOptionChosen) {
            return '';
        }
        let items = [];
        if (menuChosen == 'Quick_Actions') {
            items = QuickActions[menuOptionChosen]['options'];
        } else {
            items = AllItems[menuOptionChosen]['options'];
        }
        let level = 0;
        return (
            <>
                {renderMenuOneOption(items, level)}
            </>
        );
    };

    const renderMenuOneOption = (options, level) => {
        let sorted = [];
        if (menuInEnglish) {
            sorted = Object.values(options).sort((a, b) => a.name.localeCompare(b.name));
        } else {
            sorted = Object.values(options).sort((a, b) => a.name_loc.localeCompare(b.name_loc));
        }
        level++;
        const listItems = sorted.map(item => {
            let icon = item['icon'] ? (item['icon'] + ' ') : null;
            if (icon) {
                icon = <HTML.Icon tag="i" type={icon} />;
            }
            let name = '';
            if (menuInEnglish) {
                name = decode_html_entity(item['name']);
            } else {
                name = decode_html_entity(item['name_loc']);
            }
            let href = void(0);
            if (item['url']) {
                href = item['url'];
                if (item['__menu_id']) {
                    href+= (href.search(/\?/) == -1 ? '?' : '&') + '__menu_id=' + item['__menu_id'];
                }
            }
            return (
                <>
                    <li>
                        <MenuListAllItemsOne className="btn btn-link" href={href}>
                            {icon} {name}
                        </MenuListAllItemsOne>
                        {!!href && (
                            <MenuListAllItemsNewWindow href={href} target="_blank">
                                <HTML.Icon tag="i" type="material-symbols-outlined light open_in_new" />
                            </MenuListAllItemsNewWindow>
                        )}
                        {/* Options Generator */}
                        {item['options_generator'] && (
                            <OptionsGeneratorRenderer
                                url={item['options_generator']}
                            />
                        )}
                        {/* Options */}
                        {Object.values(item['options']).length > 0 && (
                            <>
                                {renderMenuOneOption(item['options'], level)}
                            </>
                        )}
                    </li>
                </>
            );
        });
        return (
            <>
                <MenuListAllItemsUl className={'numbers_menu_level_' + level}>
                    {listItems}
                </MenuListAllItemsUl>
            </>
        );
    };

    const alertDismissClick = async (id: any) => {
        let result = await RequestAPIPost('/API/V1/UM/Alerts/_DismissAlert', {
            um_usralert_id: id,
        });
        if (result?.success) {
            queryForNewAlerts();
        }
    };

    const handleRightRailClick = (rightRail: any) => {
        const url = new URL(window.location.href);
        if (rightRail) {
            url.searchParams.set('__right_rail_panel', '0');
        } else {
            url.searchParams.set('__right_rail_panel', '1');
        }
        window.location.href = url.toString();
    };

    const renderAlertList = () => {
        const listItems = Object.values(alertList).map(item => {
            return (
                <>
                    <tr>
                        <td width="50%">
                            {item['um_usralert_um_usralrttype_name']}
                        </td>
                        <td width="50%" align="right">
                            {item['um_usralert_ago']}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            {!!item['um_usralert_url'] ? (
                                <a href={item['um_usralert_url']}>{item['um_usralert_description_loc']}</a>
                            ) : (
                                <>
                                    {item['um_usralert_description_loc']}
                                </>
                            )}
                            {!!item['um_usralert_body'] && (
                                <>
                                    <br/>
                                    {item['um_usralert_body']}
                                </>
                            )}
                        </td>
                    </tr>
                    <tr>
                        <td width="50%">
                            {item['um_usralert_um_user_name']}{', #'}{item['um_usralert_um_user_id']}
                        </td>
                        <td width="50%" align="right">
                            <button className="btn btn-secondary" onClick={() => alertDismissClick(item['um_usralert_id'])}>{loc('NF.Form.Dismiss', 'Dismiss')}</button>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <hr/>
                        </td>
                    </tr>
                </>
            );
        });
        return (
            <>
                <table>
                    <tr>
                        <td width="95%">
                            <h2>{loc('NF.Form.Notification', 'Notification')}</h2>
                        </td>
                        <td width="5%">
                            <MenuListCloseIcon className="material-symbols-outlined bold" onClick={() => setAlertOpened(false)}>
                                <HTML.Icon type="material-symbols-outlined bold close" />
                            </MenuListCloseIcon>
                        </td>
                    </tr>
                </table>
                <hr/>
                {alertList.length > 0 ? (
                    <table width="100%">
                        {listItems}
                    </table>
                ) : (
                    <div className="text-danger">{loc('NF.Error.NoRowsFound', 'No rows found!')}</div>
                )}
             </>
        );
    };

    return (
        <>
            <div>
                <div class="row">
                    {!isMobile && (
                        <>
                            <div class="col col-md-2">
                                <img src={BrandLogo} width="auto" height="50" alt="Logo" style={{verticalAlign: 'middle', height: '50px', width: 'auto'}} />
                            </div>
                        </>
                    )}
                    <div class={isMobile ? "col col-md-6" : "col col-md-4"}>
                        <table width="100%">
                            <tr>
                                <td width="5%">
                                    <MenuListIcon ref={menuListIconRef} onClick={() => { setSearchOpened(false); toggleMenu(!menuOpened);}}>
                                        {!menuOpened && <HTML.Icon class="tw:text-4xl" type="material-symbols-outlined regular menu" />}
                                        {menuOpened && <HTML.Icon class="tw:text-4xl tw:text-red-600" type="material-symbols-outlined fill menu" />}
                                    </MenuListIcon>
                                </td>
                                <td>
                                    <MenuSearchHolder>
                                        <MenuSeachBackground>
                                            {!searchType && (
                                                <HTML.Icon class="tw:text-grey-600" type="material-symbols-outlined bold search" onClick={() => setSearchOpenedType(!searchOpenedType)} />
                                            )}
                                            {!!searchType && (
                                                <HTML.Icon class="tw:text-grey-600" type={searchType.icon} onClick={() => setSearchOpenedType(!searchOpenedType)} />
                                            )}
                                            {Authorized && searchOpenedType && (
                                                <>
                                                    {SmallSearchTypeBar({options: MenuSearches, change: (item) => {
                                                        setSearchType(item);
                                                        setSearchOpenedType(false);
                                                        setMenuOpened(false);
                                                        setSearchOpened(true);
                                                        setSearchInputValue('');
                                                        searchInputRef.current.focus();
                                                    }})}
                                                </>
                                            )}
                                        </MenuSeachBackground>
                                        <MenuSeachInput type="search" ref={searchInputRef} placeholder={!searchType ? loc('NF.Form.Search', 'Search') : searchType['name']} value={searchInputValue} onFocus={(e) => {setMenuOpened(false); setSearchOpened(true);}} onKeyup={(e) => searchOnKeyup(e)} onChange={handleSearchInputChange} />
                                    </MenuSearchHolder>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" style={{height: '1px'}}>
                                    <>
                                        {menuOpened && <MenuListBoxHolder ref={menuListHolderRef} style={{height: menuListHolderHeight + 'px', width: (isMobile ? (menuWindowWidth - 20 + 'px') : '40em')}}>
                                            <table width="100%">
                                                <tr>
                                                    <td width="50%" valign="top" style={{borderRight: '1px solid #ccc', width: (isMobile ? ((menuWindowWidth - 20)/2 + 'px') : '20em')}}>
                                                        <div ref={menuGeneralItemsRef}>
                                                            <MenuListAllItemsOne className="btn btn-link" href={void(0)} onClick={() => setMenuChosen('All_Items')}>
                                                                <Loc lkey="NF.System.AllItems" ltext="All Items" />
                                                            </MenuListAllItemsOne>
                                                            <br/>
                                                            {Authorized && (
                                                                <>
                                                                    <MenuListAllItemsOne className="btn btn-link" href={void(0)} onClick={() => setMenuChosen('Recently_Visited')}>
                                                                        <Loc lkey="NF.System.RecentlyVisited" ltext="Recently Visited" />
                                                                    </MenuListAllItemsOne>
                                                                    <br/>
                                                                </>
                                                            )}
                                                            {Authorized && (
                                                                <>
                                                                    <MenuListAllItemsOne className="btn btn-link" href={void(0)} onClick={() => setMenuChosen('Favorites')}>
                                                                        <Loc lkey="NF.System.Favorites" ltext="Favorites" />
                                                                    </MenuListAllItemsOne>
                                                                    <br/>
                                                                </>
                                                            )}
                                                            {Authorized && (
                                                                <>
                                                                    <MenuListAllItemsOne className="btn btn-link" href={void(0)} onClick={() => setMenuChosen('Quick_Actions')}>
                                                                        <Loc lkey="NF.Form.QuickActions" ltext="Quick Actions" />
                                                                    </MenuListAllItemsOne>
                                                                    <br/>
                                                                </>
                                                            )}
                                                            <table width="100%">
                                                                <tr>
                                                                    <td width="85%">
                                                                        <MenuListAllItemsOne className="btn btn-link" href={void(0)} onClick={() => setMenuInEnglish(!menuInEnglish)}>
                                                                            <Loc lkey="NF.System.InEnglish" ltext="In English" />
                                                                        </MenuListAllItemsOne>
                                                                    </td>
                                                                    <td width="15%"><input type="checkbox" checked={menuInEnglish} onClick={() => setMenuInEnglish(!menuInEnglish)} /></td>
                                                                </tr>
                                                            </table>
                                                            <hr/>
                                                        </div>
                                                        {renderMenuAllItems()}
                                                    </td>
                                                    <td width="50%" valign="top" style={{width: (isMobile ? ((menuWindowWidth - 20)/2 + 'px') : '20em')}}>
                                                        <table width="100%">
                                                            <tr>
                                                                <td width="95%">
                                                                    {renderMenuChosenTitle()}
                                                                </td>
                                                                <td width="5%">
                                                                    <MenuListCloseIcon className="material-symbols-outlined bold" onClick={() => toggleMenu(false)}>
                                                                        <HTML.Icon type="material-symbols-outlined bold close" />
                                                                    </MenuListCloseIcon>
                                                                </td>
                                                            </tr>
                                                            <tr style={{borderTop: '1px solid #ccc'}}>
                                                                <td width="100%" colspan="2" valign="top">
                                                                    <div style={{height: menuListHolderHeight - 30 + 'px'}}>
                                                                        <MenuListAllItemsOneItemHolder>
                                                                            {menuChosen == 'All_Items' && menuOptionChosen && renderMenuOneItem()}
                                                                            {menuChosen == 'Recently_Visited' && renderMenuRecentlyVisited()}
                                                                            {menuChosen == 'Favorites' && renderMenuFavorites()}
                                                                            {menuChosen == 'Quick_Actions' && menuOptionChosen && renderMenuOneItem()}
                                                                        </MenuListAllItemsOneItemHolder>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </table>
                                        </MenuListBoxHolder>}
                                        {searchOpened && <MenuSearchBoxHolder ref={searchListHolderRef} style={{height: menuListHolderHeight + 'px', overflowY: 'scroll', width: (isMobile ? (menuWindowWidth - 20 + 'px') : '40em')}}>
                                            <table width="100%">
                                                <tr>
                                                    <td width="95%" valign="top" style={{padding: '1em'}}>
                                                        <>
                                                            {!searchType && (
                                                                <>
                                                                    {renderSearch()}
                                                                </>
                                                            )}
                                                            {Authorized && !!searchType && (
                                                                <>
                                                                    {renderTypedSearch()}
                                                                </>
                                                            )}
                                                            {Authorized && !!searchType && (
                                                                <>
                                                                    <hr />
                                                                    <SearchTypeDescriptionRenderer
                                                                        url="/Numbers/Backend/System/Modules/Controller/MenuSearches/_ModelDescription"
                                                                        params={{sm_menusearch_code: searchType['code']}}
                                                                        change={(item) => {
                                                                            setSearchInputValue('[' + item + ']' + ' = ');
                                                                            searchInputRef.current.focus();
                                                                        }}
                                                                        paste={() => {
                                                                            const clipboardContent = window.navigator.clipboard.readText().then((text) => {
                                                                                setSearchInputValue(searchInputValue + text);
                                                                            });
                                                                        }}
                                                                    />
                                                                </>
                                                            )}
                                                        </>
                                                    </td>
                                                    <td width="5%" valign="top" align="right">
                                                        <MenuListCloseIcon className="material-symbols-outlined bold" onClick={() => setSearchOpened(false)}>
                                                            <HTML.Icon type="material-symbols-outlined bold close" />
                                                        </MenuListCloseIcon>
                                                    </td>
                                                </tr>
                                            </table>
                                        </MenuSearchBoxHolder>}
                                    </>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col col-md-6">
                        <table className="tw:float-right" style={{height: '3em'}}>
                            <tr>
                                <td class="align-middle">
                                    <MenuLinkLanguage href={void(0)} onClick={() => setLanguageOpened(!languageOpened)}>
                                        {' '}<HTML.Icon tag="i" type="fas fa-globe" />{' '}{WebStorageGetItem('i18n_language_code')}{' '}
                                    </MenuLinkLanguage>
                                    {languageOpened && <SmallMenuLanguageBar />}
                                </td>
                                {Authorized && <td class="align-middle">
                                    <MenuLinkAlerts href={void(0)} onClick={() => setAlertOpened(!alertOpened)}>
                                        {alertTotal > 0 ? (
                                            <IconWithBadge icon="far fa-bell" counter={alertTotal} bg_type="light" text_type="dark" />
                                        ) : (
                                            <HTML.Icon tag="i" type="fa-regular fa-bell-slash" />
                                        )}
                                    </MenuLinkAlerts>
                                    {alertOpened && (
                                        <MenuListHolder ref={alertHolderRef} style={{height: menuListHolderHeight + 'px', right: 0, padding: '1em'}}>
                                            {renderAlertList()}
                                        </MenuListHolder>
                                    )}
                                </td>}
                                {Authorized && (
                                    <>
                                        <td class="align-middle">
                                            <MenuLinkAlerts href={void(0)} onClick={() => handleRightRailClick(RightRail)}>
                                                <HTML.Icon tag="i" type={RightRail ? 'fa-solid fa-circle-question' : 'fa-regular fa-circle-question'} />
                                            </MenuLinkAlerts>
                                        </td>
                                    </>
                                )}
                                {!Authorized && <td class="align-middle">
                                    <MenuLink href="/Numbers/Users/Users/Controller/Register/_Simple">
                                        <Loc lkey="NF.Form.Register" ltext="Register" />
                                    </MenuLink>
                                </td>}
                                {!Authorized && <td class="align-middle">
                                    <MenuLink href="/Numbers/Users/Users/Controller/Login/_Index">
                                        <Loc lkey="NF.Form.SignIn" ltext="Sign In" />
                                    </MenuLink>
                                </td>}
                                {Authorized && <td class="align-middle">
                                    <MenuLinkAvatar href={void(0)} onClick={() => setInitialsOpened(!initialsOpened)}>
                                        <Avatar name={User['name']} />
                                    </MenuLinkAvatar>
                                    {initialsOpened && <SmallMenuUserAvatar name={User['name']} />}
                                </td>}
                            </tr>
                        </table>
                    </div>
                </div>
			</div>
        </>
    );
}

export default Menu;
