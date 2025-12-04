class RazorpayPayment {
    constructor(options = {}) {
        this.options = {
            key: options.key || '',
            amount: options.amount || 0,
            currency: options.currency || 'INR',
            name: options.name || 'Aditi Yoga',
            description: options.description || 'Course Payment',
            image: options.image || '/assets/images/logo.png',
            order_id: options.order_id || null,
            handler: options.handler || function(response) {
                console.log('Payment successful', response);
            },
            prefill: options.prefill || {
                name: '',
                email: '',
                contact: ''
            },
            notes: options.notes || {},
            theme: options.theme || {
                color: '#3399cc'
            },
            modal: options.modal || {
                ondismiss: function() {
                    console.log('Payment modal dismissed');
                }
            }
        };
        
        this.razorpay = null;
    }
    
    init() {
        if (typeof Razorpay === 'undefined') {
            this.loadScript()
                .then(() => this.createPayment())
                .catch(error => console.error('Failed to load Razorpay SDK', error));
        } else {
            this.createPayment();
        }
    }
    
    loadScript() {
        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = 'https://checkout.razorpay.com/v1/checkout.js';
            script.async = true;
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }
    
    createPayment() {
        this.razorpay = new Razorpay(this.options);
        this.razorpay.open();
    }
}

// Example usage:
// const payment = new RazorpayPayment({
//     key: 'YOUR_RAZORPAY_KEY',
//     amount: 1000, // in paise
//     currency: 'INR',
//     name: 'Aditi Yoga',
//     description: 'Course Enrollment',
//     handler: function(response) {
//         // Handle successful payment
//         console.log('Payment successful', response);
//     },
//     prefill: {
//         name: 'John Doe',
//         email: 'john@example.com',
//         contact: '9999999999'
//     },
//     notes: {
//         course_id: '123'
//     }
// });
// 
// // To start payment
// payment.init();
