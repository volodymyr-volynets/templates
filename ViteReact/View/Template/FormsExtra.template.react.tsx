import React, { useState, useEffect } from '/node_modules/react';
import { RequestAPIPost } from '/src/Numbers/Request.ts';
import { SocketInstance } from '/src/Numbers/SocketIO.js';
// import tailwind 4 via 2 helpers
import '/src/Numbers/view_tailwind.css';
import '/src/tailwind.css';
// jquery
import $ from '/node_modules/jquery';

function FormsExtra({ props, loaded }: any) {
    const {
        user_id: UserID,
        user_data: UserData,
        authorized: Authorized,
    } = props;

    const [intervalTime, setIntervalTime] = useState(Date.now());
    const [lastUpdateTime, setLastUpdateTime] = useState(Date.now());
    //const [time, setTime] = useState(Date.now());
    const [socketInstanceIsConnected, setSocketInstanceIsConnected] = useState(SocketInstance.connected);
    const [openedForms, setOpenedForms] = useState({});
    const [openedRooms, setOpenedRooms] = useState({});
    const [allRooms, setAllRooms] = useState({});

    const syncOpenedForms = () => {
        var forms = openedForms;
        var new_forms = false;
        var rooms = openedRooms;
        var all = allRooms;
        document.querySelectorAll('.nf_form_update_hidden').forEach((form) => {
            const action = JSON.parse(form.dataset.formActions as string);
            if (!action.form_link) {
                return;
            }
            if (!forms[action.form_link]) {
                forms[action.form_link] = action;
                forms[action.form_link]['initialized'] = false;
                new_forms = true;
                rooms[action.form_link] = {
                    rooms: [],
                    initialized: false,
                };
                for (let i in action.websockets_rooms) {
                    rooms[action.form_link].rooms.push(action.websockets_rooms[i].form_room);
                    all[action.websockets_rooms[i].form_link] = action.websockets_rooms[i];
                }
            } else {
                // need to update timestamp
                for (let i in action.websockets_rooms) {
                    if (all[action.websockets_rooms[i].form_link].timestamp == action.websockets_rooms[i].timestamp) {
                        continue;
                    }
                    all[action.websockets_rooms[i].form_link] = action.websockets_rooms[i];
                    //console.log('All rooms:', all[action.websockets_rooms[i].form_link]);
                    new_forms = true;
                }
            }
        });
        if (new_forms) {
            setOpenedForms(forms);
            setOpenedRooms(rooms);
            setAllRooms(all);
        }
    };

    const initOpenedRooms = () => {
        let rooms = openedRooms;
        for (let i in rooms) {
            if (rooms[i].initialized) {
                continue;
            }
            SocketInstance.emit('join', {'rooms': rooms[i].rooms});
            rooms[i].initialized = true;
        }
        setOpenedRooms(rooms);
    };

    const queryForFormUpdates = async () => {
        let result = await RequestAPIPost('/Numbers/Backend/System/Modules/Controller/FormUpdates/_Index', {
            user_id: UserID,
            open_rooms: allRooms,
        });
        if (!result) {
            return;
        }
        let needResync = false;
        if (result.success) {
            for (let i in result.data) {
                let messages_function = '';
                if (result.form_messages[i]) {
                    messages_function = '&nbsp;<span>' + result.form_messages[i] + '</span>';
                }
                $('#form_' + i + '_actions_updates').html('<span class="text-danger">' + result.data[i].join(', ') + '</span>' + messages_function);
                // for lists we need to check if we updated the item
                if (result.need_refresh[i] && allRooms[i].initiator_class == 'list' && result.data_hashed_pk && result.data_hashed_pk[i]) {
                    let found = false;
                    for (const j in result.data_hashed_pk[i]) {
                        let link = $('[data-hashed-pk="' + result.data_hashed_pk[i][j] + '"]', '#form_' + i + '_form');
                        if (link.length) {
                            link.addClass('numbers_frontend_form_link_animation');
                            link.addClass('numbers_frontend_form_link_refresh');
                            found = true;
                        }
                    }
                    if (found) {
                        $('#form_' + i + '_actions_link_refresh').addClass('numbers_frontend_form_link_animation');
                    }
                } else if (result.need_refresh[i]) { // make refresh button flashing
                    $('#form_' + i + '_actions_link_refresh').addClass('numbers_frontend_form_link_animation');
                }
                //console.log('Updated room: ', allRooms[i]);
                needResync = true
            }
        }
        if (needResync) {
            syncOpenedForms();
            initOpenedRooms();
        }
        // set last update time
        setLastUpdateTime(Date.now());
    };

    // we need to load all forms from the page
    useEffect(() => {
        // initialize sockets
        SocketInstance.on('connect', () => {
            setSocketInstanceIsConnected(true);
        });
        SocketInstance.on('disconnect', () => {
            setSocketInstanceIsConnected(false);
        });
        if (!socketInstanceIsConnected) {
            SocketInstance.connect();
        }
        SocketInstance.on('update', async (message) => {
            syncOpenedForms();
            initOpenedRooms();
            queryForFormUpdates();
        });

        // first time we call everything
        syncOpenedForms();
        initOpenedRooms();
        queryForFormUpdates();

        const interval = setInterval(() => {
            syncOpenedForms();
            initOpenedRooms();
            setIntervalTime(Date.now());
        }, 1000);

        return () => {
            // disable sockets
            SocketInstance.off('connect');
            SocketInstance.off('disconnect');
            SocketInstance.off('update');
            SocketInstance.disconnect();
            // disable interval
            clearInterval(interval);
        }
    }, []);

    // if 15 seconds pass we auto refresh
    useEffect(() => {
        if (((intervalTime - lastUpdateTime) / 1000) > 15) {
            queryForFormUpdates();
        }
        return () => {};
    }, [intervalTime, lastUpdateTime]);

    return (
        <>
            <div class="hidden">
                &nbsp;
            </div>
        </>
    );
}

export default FormsExtra;
