import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import type PostStream from 'flarum/forum/components/PostStream';
import MoreDiscussions from './components/MoreDiscussions';

app.initializers.add('datlechin-more-discussions', () => {
  extend<PostStream, 'endItems'>('flarum/forum/components/PostStream', 'endItems', function (items) {
    items.add('moreDiscussions', <MoreDiscussions key={`moreDiscussions${this.discussion.id()}`} discussion={this.discussion} />, -110);
  });
});
