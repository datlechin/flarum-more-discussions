import Component, { type ComponentAttrs } from 'flarum/common/Component';
import type Discussion from 'flarum/common/models/Discussion';
import type Mithril from 'mithril';
export interface MoreDiscussionsAttrs extends ComponentAttrs {
    discussion: Discussion;
}
export default class MoreDiscussions extends Component<MoreDiscussionsAttrs> {
    loading: boolean;
    discussions: Discussion[];
    oninit(vnode: Mithril.Vnode<MoreDiscussionsAttrs, this>): void;
    view(): JSX.Element | null;
    sort(): string | undefined;
    load(): void;
}
