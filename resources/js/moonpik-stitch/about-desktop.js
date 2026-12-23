export default function init(root, byId, listen) {

    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { byId('mobile-nav-drawer').close() },
    });
}
