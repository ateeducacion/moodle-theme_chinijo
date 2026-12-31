// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Verbs on the activity cards of the course page.
 *
 * Above the name of each activity, one everyday verb says what the learner does
 * in it ("Read", "Hand in"). Screen readers
 * already announce the type of activity with its name, so the verb is hidden
 * from them. Nothing of Moodle's own card is changed or removed.
 *
 * @module     theme_chinijo/activity_cards
 * @copyright  2026 Área de Tecnología Educativa (ATE), Gobierno de Canarias
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getItems, getNext} from 'theme_chinijo/completion_feedback';

const SELECTORS = {
    CONTENT: '.course-content',
    ACTIVITY: 'li.activity[data-for="cmitem"]',
    NAME_AREA: '.activity-name-area',
    PROGRESS: '[data-region="theme_chinijo-progress"][data-items]',
    COMPLETION: '.activity-completion',
    DONE_CONTROL: '[data-action="toggle-manual-completion"], .completion-dropdown .btn-success, ' +
        '.completion-dropdown .btn-subtle-success',
    STATE: '.theme-chinijo-row-state',
    VERB: '.theme-chinijo-verb',
};

/**
 * The module name of an activity of the course page, from its "modtype_" class.
 *
 * @param {HTMLElement} activity Activity list item.
 * @returns {string}
 */
export const getModname = (activity) => {
    const modtype = [...activity.classList].find((name) => name.startsWith('modtype_'));
    return modtype ? modtype.slice('modtype_'.length) : '';
};

/**
 * Add the verb to one activity card, once.
 *
 * @param {HTMLElement} activity Activity list item.
 * @param {Object} verbs Verb by module name.
 */
const addVerb = (activity, verbs) => {
    const verb = verbs[getModname(activity)];
    const area = activity.querySelector(SELECTORS.NAME_AREA);
    if (!verb || !area || area.querySelector(SELECTORS.VERB)) {
        return;
    }
    const label = document.createElement('span');
    label.className = 'theme-chinijo-verb';
    label.setAttribute('aria-hidden', 'true');
    label.textContent = verb;
    area.prepend(label);
};

/**
 * Keep the status next to Moodle's controls without repeating an existing completion label.
 *
 * @param {HTMLElement} activity Activity list item.
 * @param {string} state Current, done or empty.
 * @param {Object} labels Localised state labels.
 */
const showState = (activity, state, labels) => {
    const area = activity.querySelector(SELECTORS.COMPLETION) || activity.querySelector(SELECTORS.NAME_AREA);
    if (!area) {
        return;
    }
    const previous = area.querySelector(SELECTORS.STATE);
    if (!state || (state === 'done' && area.querySelector(SELECTORS.DONE_CONTROL))) {
        previous?.remove();
        return;
    }
    if (previous?.dataset.state === state) {
        return;
    }
    const badge = previous || document.createElement('span');
    badge.className = 'theme-chinijo-row-state';
    badge.dataset.state = state;
    badge.textContent = labels[state];
    if (!previous) {
        area.prepend(badge);
    }
};

/**
 * Decorate new cards and reflect confirmed changes to the path's data-items.
 *
 * @param {Object} verbs Verb by module name.
 * @param {string} current Label for the next activity.
 * @param {string} done Label for a completed activity.
 */
export const init = (verbs, current, done) => {
    const content = document.querySelector(SELECTORS.CONTENT);
    if (!content || document.body.classList.contains('editing')) {
        return;
    }
    const region = document.querySelector(SELECTORS.PROGRESS);
    const decorate = () => {
        const items = region ? getItems(region) : [];
        const next = getNext(items);
        const states = new Map(items.map(item => [item.cmid, item.done ? 'done' : '']));
        if (next) {
            states.set(next.cmid, 'current');
        }
        content.querySelectorAll(SELECTORS.ACTIVITY).forEach((activity) => {
            addVerb(activity, verbs);
            showState(activity, states.get(Number(activity.dataset.id)), {current, done});
        });
    };
    decorate();
    const observer = new MutationObserver(decorate);
    observer.observe(content, {childList: true, subtree: true});
    if (region) {
        observer.observe(region, {attributeFilter: ['data-items']});
    }
};
