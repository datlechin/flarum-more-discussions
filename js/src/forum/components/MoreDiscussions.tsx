import app from 'flarum/forum/app';
import Component, { type ComponentAttrs } from 'flarum/common/Component';
import LoadingIndicator from 'flarum/common/components/LoadingIndicator';
import DiscussionListItem from 'flarum/forum/components/DiscussionListItem';
import type Discussion from 'flarum/common/models/Discussion';
import type Mithril from 'mithril';

export interface MoreDiscussionsAttrs extends ComponentAttrs {
  discussion: Discussion;
}

const GAMIFICATION_SORTS = ['-hotness', '-votes'];

// DiscussionListItem shows the first post or the reply count for these sort names.
const LIST_SORTS: Record<string, string> = {
  '-commentCount': 'top',
  '-createdAt': 'newest',
  createdAt: 'oldest',
};

export default class MoreDiscussions extends Component<MoreDiscussionsAttrs> {
  loading = true;
  discussions: Discussion[] = [];

  oninit(vnode: Mithril.Vnode<MoreDiscussionsAttrs, this>) {
    super.oninit(vnode);

    this.load();
  }

  view() {
    if (!this.loading && this.discussions.length === 0) return null;

    const name = app.forum.attribute<string>('datlechin-more-discussions.blockName');
    const sort = this.sort();

    return (
      <div className="MoreDiscussions DiscussionList">
        <h2 className="MoreDiscussions-title">
          {name ? m.trust(name) : app.translator.trans('datlechin-more-discussions.forum.block_default_name')}
        </h2>
        {this.loading ? (
          <LoadingIndicator />
        ) : (
          <ul className="DiscussionList-discussions">
            {this.discussions.map((discussion) => (
              <li key={discussion.id()} data-id={discussion.id()}>
                <DiscussionListItem discussion={discussion} params={{ sort: sort && LIST_SORTS[sort] }} />
              </li>
            ))}
          </ul>
        )}
      </div>
    );
  }

  sort(): string | undefined {
    const sort = app.forum.attribute<string>('datlechin-more-discussions.filterBy');

    if (!sort || (GAMIFICATION_SORTS.includes(sort) && !('fof-gamification' in flarum.extensions))) return undefined;

    return sort;
  }

  load() {
    const discussion = this.attrs.discussion;
    const sort = this.sort();
    const filter: Record<string, string> = { '-id': discussion.id()! };

    if (app.forum.attribute<boolean>('datlechin-more-discussions.isRelated')) {
      filter.q = discussion.title();
    }

    app.store
      .find<Discussion[]>('discussions', {
        filter,
        page: { limit: app.forum.attribute<number>('datlechin-more-discussions.discussionLimit') },
        ...(sort && { sort }),
      })
      .then((discussions) => {
        this.discussions = discussions;
      })
      .finally(() => {
        this.loading = false;
        m.redraw();
      });
  }
}
