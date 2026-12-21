@extends('front-end.layout.main')
@section('content')
<section class="about-printing">
    <div class="container">
        <div class="about-printing">
            <h1>Photo Printing Guide</h1>
            <p>At <strong>Shadows Affordable Memories</strong>, we understand how much time, effort and creativity goes into capturing photographs, editing images and creating digital scrapbook pages.</p>
            <p>We’ve put together some helpful information to guide you through preparing your images and getting the best possible results from your finished prints.</p>
            <p>Whether you’re a photographer, scrapbooker or simply someone who loves printing their memories, we’re here to help.</p>

            <h4>Our Professional Printing Process</h4>
            <p>At Shadows Affordable Memories, all our printing is completed in-house at our family-owned business in <strong>Glenreagh, NSW</strong>.</p>
            <p>We use professional Epson printing equipment, including:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 14px 20px;">
                <li><strong>Epson SureLab D3000</strong></li>
                <li><strong>Epson SureLab D860</strong></li>
                <li><strong>Epson SureColor P9070</strong></li>
            </ul>
            <p>Our photographic prints and digital scrapbook pages are printed on <strong>professional lustre photographic paper</strong>, providing rich colours, fine detail and a subtle textured finish.</p>
            <p>From the moment we receive your order through to printing, checking and packing, everything is personally handled by our team here in Glenreagh.</p>
            <p>We check your images before printing and inspect your finished prints before carefully packing your order.</p>
            <p>If we notice an issue that may affect the quality of your finished prints, we will contact you to discuss your options before proceeding.</p>

            <h4>ICC Colour Profiles and Printer Calibration</h4>
            <p class="color_yellow"><strong>Do we use ICC colour profiles?</strong></p>
            <p>Yes, we do.</p>
            <p>Our Epson SureLab D3000 and D860 photographic printers have been professionally calibrated and configured with ICC colour profiles.</p>
            <p>Our professional printing software automatically applies the appropriate ICC colour profile during the printing process to help achieve accurate and consistent colour reproduction.</p>

            <p class="color_yellow"><strong>What is an ICC colour profile?</strong></p>
            <p>An ICC colour profile helps manage how colours are interpreted and reproduced across different devices, including computers, monitors and printers.</p>
            <p>It helps our printing software reproduce the colours in your photographs according to the capabilities of the printer and photographic paper being used.</p>

            <p class="color_yellow"><strong>Why is colour management important?</strong></p>
            <p>Colour management helps us achieve:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Consistent colour reproduction.</li>
                <li>More accurate skin tones.</li>
                <li>Consistency between print orders.</li>
                <li>Better reproduction of colours and tonal detail.</li>
                <li>Greater consistency when printing professionally edited photographs and digital scrapbook pages.</li>
            </ul>
            <p>While colour management helps improve accuracy, some differences between digital screens and finished photographs can still occur.</p>

            <h4>Understanding Colour Spaces</h4>
            <p>A colour space determines the range of colours available within a digital image.</p>
            <p>Choosing the correct colour space is an important part of preparing your photographs for printing.</p>
            <p class="color_yellow"><strong>Which colour space should I use?</strong></p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li><strong>sRGB</strong> – Preferred</li>
                <li><strong>Adobe RGB (1998)</strong> – Accepted</li>
                <li><strong>CMYK</strong> – Not accepted</li>
            </ul>

            <p class="color_yellow"><strong>sRGB Colour Space</strong></p>
            <p>At Shadows Affordable Memories, we recommend preparing your photographs and digital scrapbook pages in <strong>sRGB</strong>.</p>
            <p>It provides a widely supported colour space that works well with our photographic printing process.</p>

            <p class="color_yellow"><strong>Adobe RGB (1998)</strong></p>
            <p>Adobe RGB contains a wider range of certain colours than sRGB and is commonly used by photographers and professional image editors.</p>
            <p>We accept Adobe RGB files. Please ensure the correct colour profile is embedded when saving your image.</p>

            <p class="color_yellow"><strong>CMYK Colour Space</strong></p>
            <p>CMYK is commonly used for other types of printing, such as magazines, newspapers, brochures and large commercial print runs.</p>
            <p>These types of printing use a different process from our photographic printing workflow.</p>
            <p>Our photographic printing software requires RGB image files.</p>
            <p>Supplying an incorrectly prepared CMYK file may result in dull, flat or inaccurate colours.</p>
            <p>Please convert your CMYK images to <strong>sRGB</strong> before uploading them to our website.</p>

            <p class="color_yellow"><strong>Should I embed my colour profile?</strong></p>
            <p>Yes. Where possible, we recommend embedding your colour profile when saving or exporting your finished photographs.</p>
            <p>This helps our printing software correctly interpret the colours within your image.</p>

            <h4>Do We Edit or Adjust Your Photographs?</h4>
            <p>No. We print your photographs and digital scrapbook pages as supplied.</p>
            <p>As part of our standard printing service, we do not automatically or manually adjust:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Brightness</li>
                <li>Contrast</li>
                <li>Colour balance</li>
                <li>Saturation</li>
                <li>Sharpness</li>
                <li>Exposure</li>
                <li>Skin tones</li>
                <li>Creative filters or effects</li>
            </ul>
            <p>We also do not automatically upscale your images to artificially increase their resolution.</p>
            <p>Our professional printing software automatically applies the appropriate ICC colour profile during the printing process. This is part of our colour management process and does not alter your original image file.</p>
            <p>We understand the time and effort you put into editing your photographs and creating your digital scrapbook pages, and we respect your finished work.</p>

            <h4>Setting Your Files for Printing</h4>
            <p>Save your photographs at the correct print size you are ordering, preferably at <strong>300 PPI</strong> (pixels per inch).</p>
            <p>For example, if you are ordering a <strong>12×18-inch</strong> photograph, your recommended image settings are:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Width – 12 inches</li>
                <li>Height – 18 inches</li>
                <li>Resolution – 300 PPI</li>
                <li>Pixel dimensions – 3600 × 5400 pixels</li>
                <li>File format – JPEG</li>
            </ul>
            <p>Save your files as <strong>.jpeg</strong>, as our printing software requires JPEG files.</p>
            <p>Please ensure your filename is no longer than <strong>33 characters</strong>.</p>
            <p>If you require multiple copies of the same photograph, please include <strong>qty</strong> followed by the number of copies required at the beginning of your filename, where requested.</p>
            <p><strong>For example:</strong></p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li><strong>qty2familyphoto.jpeg</strong></li>
                <li><strong>qty3wedding.jpeg</strong></li>
                <li><strong>qty4christmas.jpeg</strong></li>
            </ul>
            <p>Please also check that the quantities selected during ordering match the number of prints you require.</p>
            <p>Before saving, please ensure your colour space is set to <strong>sRGB</strong> or <strong>Adobe RGB (1998)</strong>.</p>
            <p>Always keep a copy of your original photograph before resizing, cropping or editing your image.</p>
            <p>Where possible, avoid repeatedly opening and resaving JPEG files, as this can gradually reduce image quality.</p>

            <h4>Setting Greyscale and Black and White Files</h4>
            <p>If you are working with greyscale or black and white photographs, it is important to check your colour profile before submitting your files for printing.</p>
            <p class="color_yellow"><strong>Why is this important?</strong></p>
            <p>If your source colour space is set to <strong>Working Grey – Dot Gain 20% (Adobe ACE)</strong>, our Epson SureLab Order Controller software may not process your file correctly.</p>
            <p>This can result in your finished black and white photographs appearing with an unwanted green colour cast.</p>
            <p>To help prevent this from happening, please convert your finished photographs to <strong>sRGB</strong> before uploading them to our website.</p>
            <p class="color_yellow"><strong>How to convert your greyscale files in Adobe Photoshop</strong></p>
            <ol style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Open your finished photograph in Photoshop.</li>
                <li>Select <strong>Edit</strong>.</li>
                <li>Select <strong>Convert to Profile</strong>.</li>
                <li>Under Destination Space, select <strong>sRGB IEC61966-2.1</strong>.</li>
                <li>Click <strong>OK</strong>.</li>
                <li>Save your photograph as a high-quality JPEG with the colour profile embedded.</li>
            </ol>
            <p>Always retain a copy of your original photograph before converting your file.</p>
            <p>We do not manually convert or adjust files supplied with an incorrect greyscale colour profile as part of our standard printing service.</p>
            <p><strong>It is your responsibility to ensure that your greyscale and black and white photographs are correctly prepared before submitting your order.</strong></p>
            <p>If you require assistance converting your files, we offer this as part of our paid image editing and file correction services.</p>

            <h4>Have You Had Your Monitor Calibrated?</h4>
            <p>Calibrating your monitor is a good idea for anyone working with digital photographs, particularly professional photographers, digital scrapbookers and image editors.</p>
            <p>Monitor calibration helps improve the accuracy of the colours and adjustments you see on your screen.</p>
            <p>It can also help your finished photographs appear closer to what you see on your monitor and improve consistency across other calibrated displays.</p>
            <p>At Shadows Affordable Memories, we regularly calibrate our monitors and check our colour management settings.</p>

            <p class="color_yellow"><strong>Why do my photographs look darker when printed?</strong></p>
            <p>Mobile phones, tablets and computer monitors produce their own light, while printed photographs reflect the light around them.</p>
            <p>This can sometimes cause your finished photographs to appear darker than they do on your screen.</p>
            <p><strong>Other factors include:</strong></p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Screen brightness</li>
                <li>Monitor calibration</li>
                <li>Colour profiles</li>
                <li>Editing software settings</li>
                <li>Night mode and blue light filters</li>
                <li>The lighting used to view your finished photographs</li>
            </ul>
            <p>We recommend checking your screen brightness and monitor settings when preparing your photographs.</p>
            <p>If you are unsure how your photographs will print, we recommend ordering a test print before placing a large order.</p>

            <p class="color_yellow"><strong>What Colour Background Do We Use in Our Photo Editing Software?</strong></p>
            <p>We use a neutral grey background in our photo editing software.</p>
            <p>Grey provides a subtle background that helps focus attention on the photograph and assists when assessing brightness, contrast and colour.</p>
            <p>This is particularly useful when working with portrait photography.</p>

            <h4>Understanding Image Resolution and PPI</h4>
            <p class="color_yellow"><strong>What does PPI mean?</strong></p>
            <p>PPI stands for pixels per inch.</p>
            <p>It describes how many image pixels are available for each inch of your finished photograph.</p>
            <p>For the best possible results, we recommend preparing your photographs at <strong>300 PPI</strong> at your chosen print size, where possible.</p>

            <p class="color_yellow"><strong>Will changing my photograph to 300 PPI improve its quality?</strong></p>
            <p>Simply changing the PPI setting will not restore missing detail or improve an image that is already blurry or pixelated.</p>
            <p>A low-resolution photograph may still appear blurry when enlarged, even if the file has been saved with a setting of 300 PPI.</p>
            <p>The original image quality and available pixel dimensions are important.</p>

            <p class="color_yellow"><strong>Can I print an image below 300 PPI?</strong></p>
            <p>Yes. Many photographs can still produce pleasing results below 300 PPI, particularly larger prints viewed from a greater distance.</p>
            <p>The final result will depend on the quality of your original photograph, the selected print size and the intended viewing distance.</p>

            <h4>Recommended Image Dimensions</h4>
            <p>The following tables will help you prepare your photographs at 300 PPI.</p>

            <div class="row" style="margin-top: 12px;">
                <div class="col-md-6 mb-3">
                    <p class="color_yellow"><strong>Standard Photographic Prints</strong></p>
                    <table class="table table-sm table-dark table-bordered">
                        <thead>
                            <tr>
                                <th>Print size (inches)</th>
                                <th>Recommended pixels</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>5 × 5</td><td>1500 × 1500</td></tr>
                            <tr><td>6 × 4</td><td>1800 × 1200</td></tr>
                            <tr><td>5 × 7</td><td>1500 × 2100</td></tr>
                            <tr><td>5 × 8</td><td>1500 × 2400</td></tr>
                            <tr><td>6 × 6</td><td>1800 × 1800</td></tr>
                            <tr><td>6 × 8</td><td>1800 × 2400</td></tr>
                            <tr><td>6 × 9</td><td>1800 × 2700</td></tr>
                            <tr><td>8 × 8</td><td>2400 × 2400</td></tr>
                            <tr><td>8 × 10</td><td>2400 × 3000</td></tr>
                            <tr><td>8 × 12</td><td>2400 × 3600</td></tr>
                            <tr><td>10 × 10</td><td>3000 × 3000</td></tr>
                            <tr><td>11 × 14</td><td>3300 × 4200</td></tr>
                            <tr><td>12 × 12</td><td>3600 × 3600</td></tr>
                            <tr><td>12 × 16</td><td>3600 × 4800</td></tr>
                            <tr><td>12 × 18</td><td>3600 × 5400</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="color_yellow"><strong>Digital Scrapbook Prints</strong></p>
                    <table class="table table-sm table-dark table-bordered mb-4">
                        <thead>
                            <tr>
                                <th>Print size (inches)</th>
                                <th>Recommended pixels</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>6 × 8</td><td>1800 × 2400</td></tr>
                            <tr><td>8 × 8</td><td>2400 × 2400</td></tr>
                            <tr><td>9 × 12</td><td>2700 × 3600</td></tr>
                            <tr><td>10 × 10</td><td>3000 × 3000</td></tr>
                            <tr><td>12 × 12</td><td>3600 × 3600</td></tr>
                        </tbody>
                    </table>

                    <p class="color_yellow"><strong>Photo Enlargements</strong></p>
                    <table class="table table-sm table-dark table-bordered mb-4">
                        <thead>
                            <tr>
                                <th>Print size (inches)</th>
                                <th>Recommended pixels</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>12 × 16</td><td>3600 × 4800</td></tr>
                            <tr><td>12 × 18</td><td>3600 × 5400</td></tr>
                            <tr><td>16 × 20</td><td>4800 × 6000</td></tr>
                            <tr><td>16 × 24</td><td>4800 × 7200</td></tr>
                            <tr><td>20 × 20</td><td>6000 × 6000</td></tr>
                            <tr><td>20 × 30</td><td>6000 × 9000</td></tr>
                            <tr><td>24 × 36</td><td>7200 × 10800</td></tr>
                        </tbody>
                    </table>

                    <p class="color_yellow"><strong>Panoramic Prints</strong></p>
                    <table class="table table-sm table-dark table-bordered">
                        <thead>
                            <tr>
                                <th>Print size (inches)</th>
                                <th>Recommended pixels</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>8 × 24</td><td>2400 × 7200</td></tr>
                            <tr><td>12 × 36</td><td>3600 × 10800</td></tr>
                            <tr><td>16 × 32</td><td>4800 × 9600</td></tr>
                            <tr><td>16 × 48</td><td>4800 × 14400</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p>These dimensions are recommendations for preparing photographs at 300 PPI. They are not minimum ordering requirements.</p>
            <p>You can reverse the pixel dimensions to suit portrait or landscape photographs.</p>
            <p>Please visit our <a href="{{ url('shop') }}" style="color:#FFC205; text-decoration:underline;">online shop</a> for available print sizes and pricing.</p>

            <h4>Mobile Phone Photographs and Screenshots</h4>
            <p class="color_yellow"><strong>Can I print photographs taken on my mobile phone?</strong></p>
            <p>Absolutely. Many modern mobile phones produce photographs suitable for high-quality photographic printing.</p>
            <p>For the best results, upload the original, full-resolution photograph from your device.</p>

            <p class="color_yellow"><strong>Can I print screenshots or photographs from social media?</strong></p>
            <p>Screenshots and photographs downloaded from Facebook, Messenger, Instagram and other applications may have been compressed or reduced in size.</p>
            <p>This can result in blurry or pixelated photographs when printed.</p>
            <p>Where possible, we recommend obtaining the original photograph.</p>

            <p class="color_yellow"><strong>Why does my photograph look good on my phone but blurry when printed?</strong></p>
            <p>A photograph may appear sharp on a small mobile phone screen but show a lack of detail when enlarged.</p>
            <p>Our <a href="{{ route('design-your-prints') }}" style="color:#FFC205; text-decoration:underline;">Design Your Prints</a> feature can help you check whether your photograph has sufficient resolution for your selected print size.</p>

            <h4>Ratios – Understanding Aspect Ratios</h4>
            <p>An aspect ratio describes the relationship between the width and height of an image.</p>
            <p>Some digital cameras allow you to select an aspect ratio that matches standard photographic print sizes, such as a 6×4-inch photograph with a 3:2 ratio.</p>
            <p>Other cameras and mobile phones may use different proportions, including a 4:3 ratio.</p>

            <p class="color_yellow"><strong>Common print ratios</strong></p>
            <table class="table table-sm table-dark table-bordered" style="max-width: 520px;">
                <thead>
                    <tr>
                        <th>Aspect ratio</th>
                        <th>Common print sizes</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1:1</td><td>5×5, 8×8, 10×10, 12×12</td></tr>
                    <tr><td>2:3</td><td>4×6, 6×9, 8×12, 12×18</td></tr>
                    <tr><td>3:4</td><td>6×8, 9×12, 12×16</td></tr>
                    <tr><td>4:5</td><td>8×10, 16×20</td></tr>
                    <tr><td>5:7</td><td>5×7</td></tr>
                    <tr><td>11:14</td><td>11×14</td></tr>
                    <tr><td>1:2</td><td>16×32</td></tr>
                    <tr><td>1:3</td><td>8×24, 12×36, 16×48</td></tr>
                </tbody>
            </table>

            <p class="color_yellow"><strong>Why is the correct aspect ratio important?</strong></p>
            <p>If your photograph does not match the proportions of your selected print size, you may experience:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>White edges on your finished photographs.</li>
                <li>Uneven white borders.</li>
                <li>Unwanted cropping.</li>
                <li>Important details positioned too close to the edges.</li>
            </ul>
            <p>This can also happen if you have previously cropped your photograph.</p>
            <p>If you are selecting a white border and your image does not have the correct aspect ratio, you may notice additional white space on some sides.</p>
            <p>We recommend checking your image proportions before submitting your order.</p>

            <p class="color_yellow"><strong>Question: Why did my 14×11 photograph come back larger with white edges?</strong></p>
            <p><strong>Answer:</strong> We print your photographs to fit the photographic paper size selected when placing your order.</p>
            <p>For example, if you prepare a photograph at 14×11 inches and order an 18×12-inch print, your photograph will be proportionally enlarged to fit the selected paper when using the fit option.</p>
            <table class="table table-sm table-dark table-bordered" style="max-width: 520px;">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Dimensions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Original photograph</td><td>14 × 11 inches</td></tr>
                    <tr><td>Selected paper size</td><td>18 × 12 inches</td></tr>
                    <tr><td>Finished image size</td><td>Approximately 15.27 × 12 inches</td></tr>
                    <tr><td>White space on each side</td><td>Approximately 1.36 inches when centred</td></tr>
                </tbody>
            </table>

            <p class="color_yellow"><strong>How do I retain my original 14×11 photograph size?</strong></p>
            <p>If you require your photograph to remain exactly 14×11 inches, you can prepare your image on an 18×12-inch digital canvas.</p>
            <p>In Adobe Photoshop:</p>
            <ol style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Open your prepared 14×11-inch photograph.</li>
                <li>Select <strong>Image &rarr; Canvas Size</strong>.</li>
                <li>Change the canvas dimensions to <strong>18×12 inches</strong>.</li>
                <li>Position your photograph in the centre.</li>
                <li>Select a white canvas extension colour.</li>
                <li>Save your finished image as a high-quality JPEG.</li>
                <li>Order an 18×12-inch photographic print.</li>
            </ol>
            <p>This allows your 14×11-inch photograph to sit within the surrounding white border at its intended size, subject to normal printing tolerances.</p>
            <p>You can also <a href="{{ url('contact-us') }}" style="color:#FFC205; text-decoration:underline;">contact us</a> to discuss custom print sizes.</p>

            <h4>Digital Scrapbook Printing</h4>
            <p>We understand how much thought, creativity and time goes into creating your scrapbook layouts.</p>
            <p>From choosing photographs and writing your stories to arranging embellishments and backgrounds, every detail is important.</p>
            <p class="color_yellow"><strong>Question: What pixel dimensions should I export from my scrapbooking program?</strong></p>
            <p><strong>Answer:</strong> If you export your square scrapbook pages at <strong>3600 × 3600 pixels</strong>, you can use that size for the following scrapbook prints:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li><strong>8×8 inches</strong></li>
                <li><strong>10×10 inches</strong></li>
                <li><strong>12×12 inches</strong></li>
            </ul>
            <p>As these sizes share the same square proportions, your layout can be reduced without changing its shape.</p>
            <p>Remember that text and embellishments will appear smaller when printed at a reduced size.</p>
            <p>For <strong>6×8-inch</strong> scrapbook pages, please use:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li><strong>1800 × 2400 pixels (portrait)</strong></li>
                <li><strong>2400 × 1800 pixels (landscape)</strong></li>
            </ul>
            <p>For <strong>9×12-inch</strong> scrapbook pages, please use:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li><strong>2700 × 3600 pixels (portrait)</strong></li>
                <li><strong>3600 × 2700 pixels (landscape)</strong></li>
            </ul>
            <p>Both 6×8 and 9×12 scrapbook pages share the same aspect ratio, making them suitable for proportional resizing.</p>

            <p class="color_yellow"><strong>Preparing your scrapbook pages</strong></p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Create your layout at your intended finished print size.</li>
                <li>Use 300 PPI where possible.</li>
                <li>Save your finished layout as a high-quality JPEG.</li>
                <li>Use sRGB where possible.</li>
                <li>Keep important text, dates, photographs and embellishments away from the outer edges.</li>
                <li>Check your spelling and journalling before exporting.</li>
                <li>Check that your layout matches your selected print size.</li>
            </ul>

            <h4>Preparing Your Images in Canva</h4>
            <p>Canva is a popular choice for creating photographic layouts, scrapbook pages, collages and personalised designs.</p>
            <p class="color_yellow"><strong>Creating your design</strong></p>
            <ol style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Open Canva.</li>
                <li>Select <strong>Create a Design</strong>.</li>
                <li>Choose <strong>Custom Size</strong>.</li>
                <li>Select inches or pixels.</li>
                <li>Enter the dimensions required for your finished print.</li>
                <li>Upload your photographs.</li>
                <li>Arrange your photographs and design elements.</li>
                <li>Check that your design fills the page as intended.</li>
                <li>Keep important details away from the outer edges.</li>
            </ol>
            <p class="color_yellow"><strong>Downloading your finished design</strong></p>
            <ol style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Select <strong>Share</strong>.</li>
                <li>Select <strong>Download</strong>.</li>
                <li>Choose <strong>JPG</strong>.</li>
                <li>Select the highest available quality.</li>
                <li>Check your exported pixel dimensions.</li>
                <li>Download your finished design.</li>
                <li>Upload the completed JPEG to our website.</li>
            </ol>
            <p>For greater control over your finished resolution, we recommend creating your Canva design using the recommended pixel dimensions provided in this guide.</p>
            <p>You can also use <a href="{{ route('design-your-prints') }}" style="color:#FFC205; text-decoration:underline;">Design Your Prints</a> to check your completed layouts before placing your order.</p>

            <h4>Design Your Prints</h4>
            <p class="color_yellow"><strong>Check your photographs before you order</strong></p>
            <p>At Shadows Affordable Memories, we want to make preparing your photographs for printing as simple as possible.</p>
            <p>Our Design Your Prints feature allows you to upload, preview, crop and position your photographs while automatically checking their suitability for your selected print size.</p>
            <p class="color_yellow"><strong>What does Design Your Prints check?</strong></p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Image resolution.</li>
                <li>Selected print dimensions.</li>
                <li>Image aspect ratio.</li>
                <li>Portrait and landscape orientation.</li>
                <li>How your photograph fits within the selected print area.</li>
            </ul>
            <p class="color_yellow"><strong>Understanding your image quality rating</strong></p>
            <p>When you upload your photographs, our system automatically checks the resolution of each image against your selected print size.</p>
            <p>You will receive an individual quality rating for each photograph, along with a summary of your uploaded images and any warnings requiring your attention.</p>
            <p>If you are uploading multiple photographs, you can select <strong>Show only warnings</strong> to quickly identify images that may require attention.</p>
            <p class="color_yellow"><strong>What happens if I receive a quality warning?</strong></p>
            <p>If your photograph has insufficient resolution for your selected print size, we recommend:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Uploading a higher-resolution photograph.</li>
                <li>Using the original photograph where possible.</li>
                <li>Selecting a smaller print size.</li>
                <li>Reducing the amount of cropping or enlargement.</li>
            </ul>
            <p class="color_yellow"><strong>Can Design Your Prints improve my image quality?</strong></p>
            <p>Design Your Prints checks the suitability of your photograph for printing. It cannot improve the original quality of your image.</p>
            <p>It cannot:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Restore missing image detail.</li>
                <li>Correct blurry or out-of-focus photographs.</li>
                <li>Remove pixelation.</li>
                <li>Improve the original image resolution.</li>
            </ul>
            <p>Please remember that while your photograph may receive a very good or excellent quality rating, the original image may still be blurry or out of focus.</p>
            <p>The quality of your finished print depends on the quality of the original photograph you supply.</p>
            <p class="color_yellow"><strong>Crop and adjust your photographs</strong></p>
            <p>Using the <strong>Crop / Adjust</strong> feature, you can position your photograph within the selected print area and preview how it will fit before ordering.</p>
            <p>Always check that important details, including faces, text and dates, are positioned correctly.</p>
            <p class="color_yellow"><strong>Preview your canvas prints</strong></p>
            <p>When designing eligible canvas prints, you can also use our interactive <strong>3D preview</strong> to see how your finished canvas will look, including the wrapped edges.</p>
            <div style="margin: 14px 0 24px;">
                <a href="{{ route('design-your-prints') }}" class="btn" style="background:#69794E; color:#F5F5F2; padding:10px 22px; font-weight:700; text-transform:uppercase;">Design Your Prints</a>
            </div>

            <h4>White Borders</h4>
            <p>We offer selected photographic print sizes with a <strong>4 mm white border</strong>.</p>
            <p>White borders are a popular choice for:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Framing photographs.</li>
                <li>Traditional photographic presentation.</li>
                <li>Scrapbooking.</li>
                <li>Photographs with important details near the edges.</li>
            </ul>
            <p>If you have already added a white border to your image, selecting an additional white border may result in a larger border than expected.</p>
            <p>Small variations in border alignment may occur as the photographic paper travels through the printer guides. A small amount of movement is required for the paper to travel smoothly through the printing equipment.</p>
            <p>If your photograph has incorrect proportions, you may also notice additional white space on some sides.</p>
            <p>Selecting a white border does not automatically correct an incorrect image aspect ratio.</p>

            <h4>Printing Bleed</h4>
            <p>When photographs are printed edge to edge, a small amount of the outer image may be trimmed during the borderless printing process.</p>
            <p>Please allow for approximately <strong>2–3% cropping</strong> around the outer edges of borderless photographic prints.</p>
            <p>If you wish to retain the complete image, consider selecting a white border where available and check that your image proportions are correct.</p>

            <p class="color_yellow"><strong>How can I protect important details?</strong></p>
            <p>We recommend keeping the following away from the outer edges:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Faces</li>
                <li>Heads, hands and feet</li>
                <li>Names and dates</li>
                <li>Text and journalling</li>
                <li>Signatures</li>
                <li>Logos</li>
                <li>Decorative borders</li>
                <li>Scrapbook embellishments</li>
            </ul>
            <p>Allow your background to extend to the edge of your design while keeping important details comfortably inside the image.</p>
            <p>This is particularly important when preparing digital scrapbook pages, collages and photographs containing text.</p>

            <h4>Preparing Your Photographs for Canvas Printing</h4>
            <p>Our canvas prints are professionally printed, stretched and finished by hand at our family-owned business in Glenreagh, NSW.</p>
            <p>Each canvas is carefully gallery-wrapped around a <strong>38 mm stretcher bar</strong>, ready to hang in your home.</p>
            <p class="color_yellow"><strong>Choosing the right photograph</strong></p>
            <p>For the best possible canvas print, we recommend choosing a photograph that:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Has sufficient resolution for your selected canvas size.</li>
                <li>Is clear and in focus.</li>
                <li>Has enough space around the main subject.</li>
                <li>Has important details positioned away from the edges.</li>
                <li>Matches the proportions of your selected canvas.</li>
            </ul>
            <p class="color_yellow"><strong>Understanding canvas wrapped edges</strong></p>
            <p>When preparing your photograph for canvas printing, it is important to consider how the design will appear on the front and sides of your finished canvas.</p>
            <p>Depending on your selected layout and wrapping option, parts of your photograph may extend around the sides of the canvas.</p>
            <p>Please pay particular attention to faces, heads, hands, feet, text, dates, signatures and important background details.</p>
            <p class="color_yellow"><strong>Preview your canvas in 3D</strong></p>
            <p>Our Design Your Prints feature includes an interactive <strong>3D canvas preview</strong>, allowing you to see how your design will appear on the finished canvas before placing your order.</p>
            <p>You can check the positioning of your photograph, view the wrapped edges and make any necessary layout adjustments.</p>
            <p class="color_yellow"><strong>Can I enlarge any photograph onto canvas?</strong></p>
            <p>The suitability of your photograph will depend on its original resolution, sharpness and the canvas size you select.</p>
            <p>Our automatic resolution checker will help identify photographs that may have insufficient resolution for your selected canvas size.</p>
            <p>Remember that enlarging a photograph cannot restore missing detail or correct an out-of-focus image.</p>
            <p>We recommend checking both your image quality rating and 3D canvas preview before completing your order.</p>
            <div style="margin: 14px 0 24px;">
                <a href="{{ route('design-your-prints') }}" class="btn" style="background:#69794E; color:#F5F5F2; padding:10px 22px; font-weight:700; text-transform:uppercase;">Design Your Canvas</a>
            </div>

            <h4>Bulk Printing Discounts</h4>
            <p class="color_yellow"><strong>Question: Do you offer discounts for larger orders?</strong></p>
            <p><strong>Answer:</strong> Yes, we do!</p>
            <p>At Shadows Affordable Memories, we understand how important your photographs and memories are to you.</p>
            <p>We aim to keep our printing affordable for everyone, whether you’re updating the family photo album, completing your scrapbook collection or preparing a large photographic order.</p>
            <div class="row" style="margin-top: 10px;">
                <div class="col-md-6 mb-3">
                    <p class="color_yellow"><strong>Photo Prints and Digital Scrapbook Printing</strong></p>
                    <table class="table table-sm table-dark table-bordered">
                        <thead>
                            <tr>
                                <th>Quantity</th>
                                <th>Automatic discount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1–49</td><td>Standard pricing</td></tr>
                            <tr><td>50–79</td><td>5% off</td></tr>
                            <tr><td>80–139</td><td>10% off</td></tr>
                            <tr><td>140–179</td><td>15% off</td></tr>
                            <tr><td>180+</td><td>20% off</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6 mb-3">
                    <p class="color_yellow"><strong>Canvas Prints, Photo Enlargements and Posters</strong></p>
                    <table class="table table-sm table-dark table-bordered">
                        <thead>
                            <tr>
                                <th>Quantity</th>
                                <th>Automatic discount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>1–2</td><td>Standard pricing</td></tr>
                            <tr><td>3–5</td><td>5% off</td></tr>
                            <tr><td>6–11</td><td>10% off</td></tr>
                            <tr><td>12+</td><td>15% off</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <p>You can include different print sizes, canvas prints and digital scrapbook pages within the same order.</p>
            <p>Eligible discounts are automatically applied at checkout according to the applicable product categories.</p>
            <p>No coupon code is required.</p>
            <p><strong>Afterpay</strong> is also available to eligible customers throughout Australia and New Zealand.</p>

            <h4>Third-Party Orders</h4>
            <p>Are you a photographer or business requiring your photographs to be sent directly to your customer?</p>
            <p>We offer a third-party ordering service.</p>
            <p>When you select this option, we will send your order directly to the nominated recipient without including an invoice in their parcel.</p>
            <p>A <strong>$2.00 fee</strong> applies to cover the additional handling and postage associated with this service.</p>

            <h4>Before You Place Your Order</h4>
            <p>Please take a moment to check your photographs, print sizes, quantities and delivery details before completing your order.</p>
            <p>We also recommend reviewing any image quality warnings and checking your finished designs carefully.</p>
            <p>If you’re unsure about anything, please feel free to <a href="{{ url('contact-us') }}" style="color:#FFC205; text-decoration:underline;">contact us</a> before placing your order. We’re always happy to help.</p>

            <p class="color_yellow"><strong>Credits Not Given for Customer Errors</strong></p>
            <p>We print your photographs according to the print sizes, quantities and options you select when placing your order.</p>
            <p>It is your responsibility to ensure that you have selected the correct:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Print sizes and quantities.</li>
                <li>Image dimensions and aspect ratios.</li>
                <li>White border options.</li>
                <li>Image orientation.</li>
                <li>Colour profiles.</li>
                <li>Photographs and finished designs.</li>
                <li>Spelling, names and dates.</li>
                <li>Delivery address.</li>
            </ul>
            <p>We do not change your selected print sizes or manually adjust your images without prior arrangement.</p>
            <p>Where an order has been printed correctly according to your instructions, credits or complimentary reprints will not be provided for customer errors.</p>

            <p class="color_yellow"><strong>Setting Greyscale Files</strong></p>
            <p>It is your responsibility to ensure that your greyscale and black and white photographs are converted to <strong>sRGB</strong> before uploading them for printing.</p>
            <p>We do not manually convert or adjust files supplied with an incorrect greyscale colour profile, including <strong>Working Grey – Dot Gain 20% (Adobe ACE)</strong>, as part of our standard printing service.</p>
            <p>Incorrectly prepared greyscale files may result in an unwanted green colour cast in your finished photographs.</p>
            <p>Please refer to our instructions above on preparing greyscale and black and white photographs.</p>

            <p class="color_yellow"><strong>Important Information – Customer Responsibility</strong></p>
            <p>Please ensure that your photographs are prepared using the correct aspect ratio, print dimensions and colour profile before placing your order.</p>
            <p>Where a printing issue is caused by incorrectly prepared files, incorrect colour profiles, greyscale settings or incorrect selections made by the customer, any additional printing costs required to correct the issue will be the customer’s responsibility.</p>
            <p>If we identify an issue with your files before printing, we will contact you to discuss the available options.</p>
            <p>You will have the opportunity to make the necessary corrections yourself and resubmit your files.</p>
            <p>Alternatively, we can make the necessary adjustments on your behalf.</p>

            <h4>Image Resizing, Editing and File Correction Services</h4>
            <p>Our paid services include:</p>
            <ul style="color:#F5F5F2; margin: 6px 0 12px 20px;">
                <li>Image resizing.</li>
                <li>Cropping and aspect ratio corrections.</li>
                <li>Colour profile conversions.</li>
                <li>Greyscale to sRGB conversions.</li>
                <li>Image editing.</li>
                <li>Other file adjustments and corrections.</li>
            </ul>
            <p>These services are charged at <strong>$45 per hour</strong>, in 15-minute increments.</p>
            <table class="table table-sm table-dark table-bordered" style="max-width: 380px;">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>15 minutes</td><td>$11.25</td></tr>
                    <tr><td>30 minutes</td><td>$22.50</td></tr>
                    <tr><td>45 minutes</td><td>$33.75</td></tr>
                    <tr><td>60 minutes</td><td>$45.00</td></tr>
                </tbody>
            </table>
            <p>These charges are additional to the cost of printing and postage.</p>

            <p class="color_yellow"><strong>Approval, Digital Proofs and Payment</strong></p>
            <p>We will discuss any additional charges with you and obtain your approval before commencing any paid work.</p>
            <p>For all paid image adjustments, editing and file conversions, including greyscale files, we will provide you with a digital proof for your review and approval.</p>
            <p>Please carefully check your digital proof to ensure you are happy with the adjustments made.</p>
            <p>Your order will remain on hold, and printing will not commence until we have received both your approval of the digital proof and full payment for all additional services.</p>
            <p>Please note that this may affect your original processing and dispatch timeframe.</p>

            <h4>Need a Little Help?</h4>
            <p>We understand that preparing photographs for printing can sometimes be confusing.</p>
            <p>If you need any help or advice checking your image sizes, aspect ratios, greyscale settings or colour profiles, please feel free to contact our team before placing your order.</p>
            <p>We’re always happy to provide advice to help you get the best possible results from your photographs.</p>
            <p>Phone: <a href="tel:+61266029424" style="color:#FFC205;">02 6602 9424</a></p>
            <p>Email: <a href="mailto:shadowsphotoprinting@outlook.com" style="color:#FFC205;">shadowsphotoprinting@outlook.com</a></p>
            <p>Nothing in this guide limits your rights under applicable Australian or New Zealand consumer protection laws.</p>

            <h4>If Your Order Is Damaged in the Mail</h4>
            <p>We will resend your order if your prints are damaged in the mail.</p>
            <p>However, you will need to contact us with your order number and email us photographs of the damaged order and packaging, where possible.</p>
            <p>Please email your photographs and order details to:</p>
            <p><a href="mailto:shadowsphotoprinting@outlook.com" style="color:#FFC205;">shadowsphotoprinting@outlook.com</a></p>

            <h4>If Your Order Is Lost in the Mail</h4>
            <p>Please contact us and we will follow it up with the delivery company.</p>
            <p>If your order has been lost, we will reprint your order at no additional cost to you.</p>
            <p>If needed, we will then issue a credit.</p>
            <p class="color_yellow"><strong>If we stuff up – we pay for it!</strong></p>
        </div>
    </div>
</section>
@endsection
@section('scripts')
<script>
    $('.fade-slider').slick({
        autoplay: true,
        dots: true,
        infinite: true,
        speed: 500,
        fade: true,
        cssEase: 'linear'
    });
</script>
@endsection