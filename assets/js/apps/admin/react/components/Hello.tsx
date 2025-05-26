import React from 'react';

type Props = {
    fullName: string;
}

export default function (props: Props) {
    return <div>Hello {props.fullName}</div>;
}
