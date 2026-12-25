<div>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-razorpay-checkout', (payload) => {
                const data = Array.isArray(payload) ? payload[0] : payload;
                if (!data || !data.key || !data.order_id) {
                    return;
                }

                const options = {
                    key: data.key,
                    amount: data.amount_paise,
                    currency: 'INR',
                    name: data.school_name || 'School Management System',
                    description: 'Fee Payment (' + (data.receipt_number || '') + ')',
                    order_id: data.order_id,
                    prefill: {
                        name: data.student_name || '',
                    },
                    theme: {
                        color: '#0F1E3D',
                    },
                    handler: function (response) {
                        @this.call(
                            'verifyRazorpayPayment',
                            data.payment_id,
                            response.razorpay_payment_id,
                            response.razorpay_signature || ''
                        );
                    },
                };

                const rzp = new Razorpay(options);
                rzp.open();
            });
        });
    </script>
</div>
