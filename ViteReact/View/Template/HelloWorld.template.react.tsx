import React from '/node_modules/react';

function HelloWorld({ props }: any) {
    return (
        <>
            <h1>Hello World! {props.sentance}</h1>
        </>
    );
}

export default HelloWorld;
