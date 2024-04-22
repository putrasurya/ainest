(function (lw) {

    /**
     * Emit to open url in new tab
     */
    lw.on('openUrlInNewTab', url => {
        window.open(url, '_blank')
    })

})(window.Livewire)