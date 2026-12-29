/**
 * Sitio 5 « Museo » : l'atelier « Crea tu propia obra ».
 * Une composition d'aplats organiques (couleurs de la charte) avec le visage du logo par-dessus.
 * On peint, on gomme, on ajoute et on déplace des formes, puis on enregistre l'image (PNG).
 * Rien n'est envoyé : tout reste dans le navigateur.
 *
 * L'œuvre est une liste d'éléments vectoriels (formes et tracés) en « unités d'art » (1280 de large, centre 640,295) :
 * elle se redessine nette à toute taille. Fluidité (v0.19.1) : quatre toiles superposées, chacune ne change que si nécessaire.
 *   lienzo (l'œuvre terminée) < vivo (l'élément en cours, pas plus grand que lui) < alto (ce qui est devant la forme déplacée) < cara (le visage, dessiné une fois).
 * Un trait n'ajoute que son dernier segment ; une forme déplacée ne redessine qu'elle-même. L'anneau est un élément HTML.
 */
(function () {
	'use strict';
	var ROSTRO = 'M454.0 911.8C493.3 907.5 528.2 888.9 552.2 859.2C563.3 845.6 564.1 840.8 556.8 831.9C552.6 826.6 545.6 816.5 545.3 815.1C545.1 814.2 545.3 812.9 545.9 811.5C557.6 785.1 546.9 729.3 526.6 709.9C515.8 699.6 509.3 697.5 481.0 695.5C477.0 695.2 470.7 694.7 467.0 694.5C463.3 694.2 456.4 693.8 451.8 693.5C447.1 693.2 442.8 692.9 442.2 692.8C441.7 692.6 429.4 692.3 415.0 692.0C400.6 691.7 388.6 691.3 388.5 691.2C388.3 691.0 391.2 685.1 393.4 681.2C394.5 679.4 397.4 674.2 399.5 670.2C400.4 668.6 401.4 666.8 401.8 666.2C402.1 665.7 403.1 663.9 404.0 662.2C413.5 644.4 425.7 623.1 426.6 622.6C427.7 622.0 438.9 618.0 457.0 611.7C462.1 609.9 467.8 607.9 469.8 607.2C471.7 606.5 474.8 605.4 476.8 604.8C478.7 604.1 484.5 602.1 489.8 600.3C558.0 576.4 561.0 575.6 589.2 573.7C620.3 571.7 646.9 574.3 660.6 580.7C679.8 589.8 676.4 619.0 654.2 635.3C620.8 659.8 585.2 696.4 572.3 719.5C558.2 744.9 562.4 772.1 582.4 784.2C597.6 793.4 615.5 788.5 651.2 765.1C664.8 756.3 668.4 753.3 683.8 738.1C696.0 726.0 701.0 721.3 714.3 709.8C736.8 690.2 744.8 682.2 773.5 650.2C776.9 646.4 781.9 640.9 784.5 638.0C790.3 631.6 805.2 614.6 811.0 607.8C813.3 605.0 815.4 602.6 815.5 602.5C818.2 599.9 828.3 586.6 831.3 581.8C850.4 550.9 859.7 518.3 859.7 481.8C859.7 467.1 859.6 465.1 857.7 452.8C853.6 425.5 843.0 402.8 825.1 383.1L821.4 379.0L822.2 375.7C827.3 355.6 820.0 335.4 799.5 312.6C782.7 293.9 749.3 277.7 717.6 273.0C685.1 268.1 660.1 269.6 636.0 277.8C633.1 278.8 630.5 279.8 630.2 280.0C630.0 280.2 628.6 280.7 627.2 281.2C620.8 283.6 608.4 290.7 599.8 296.9C577.8 312.7 562.0 332.7 539.0 373.8C538.4 374.9 535.6 379.8 532.8 384.8C530.0 389.7 527.1 394.8 526.4 396.0C525.7 397.2 523.1 402.0 520.5 406.5C517.9 411.0 513.7 418.6 511.1 423.2C508.5 427.9 506.1 432.2 505.7 432.8C505.4 433.3 504.5 435.0 503.6 436.5C502.8 438.0 500.0 443.1 497.4 447.8C494.8 452.4 492.0 457.4 491.3 458.8C490.5 460.1 489.5 461.9 489.0 462.8C488.5 463.6 487.4 465.6 486.5 467.2C485.6 468.9 484.3 471.3 483.6 472.5C478.7 481.2 460.1 514.8 458.9 517.0C458.0 518.5 457.1 520.2 456.8 520.8C456.4 521.3 455.4 523.0 454.6 524.6C453.7 526.2 452.3 528.8 451.4 530.4C450.6 532.0 448.5 535.6 446.9 538.4C445.3 541.3 444.0 543.6 444.0 543.7C444.0 543.8 442.9 545.8 441.5 548.2C440.1 550.6 439.0 552.7 439.0 552.8C439.0 552.9 438.5 553.9 437.8 554.9C437.2 555.9 435.6 558.8 434.3 561.2C431.4 566.5 430.2 568.6 429.3 570.2C428.9 570.8 427.8 572.7 426.9 574.5C424.5 578.9 411.6 602.1 410.7 603.6C410.2 604.6 407.9 605.4 374.8 617.7C350.1 626.7 339.3 630.7 326.2 635.2C321.0 637.1 315.3 639.1 313.5 639.8C298.8 645.1 251.4 660.7 233.0 666.2C218.2 670.7 213.5 672.0 206.8 673.7C203.2 674.6 198.1 675.8 195.5 676.2C192.9 676.7 189.5 677.3 188.0 677.5C183.5 678.3 170.5 678.1 166.9 677.2C156.2 674.5 151.8 669.0 151.8 658.7C151.7 649.3 156.1 643.8 169.1 636.9C177.1 632.6 186.2 629.6 206.8 624.3C224.3 619.7 230.2 618.1 252.0 611.9C272.6 606.1 308.2 594.6 322.8 589.2C325.5 588.2 330.8 586.3 334.5 584.9C358.1 576.2 385.1 564.1 398.2 556.6C400.6 555.2 402.7 554.0 402.9 554.0C403.6 554.0 413.7 546.6 415.1 545.1C423.2 535.8 420.3 519.5 408.9 511.5C398.2 504.0 377.4 500.7 359.5 503.8C356.9 504.2 353.3 504.8 351.4 505.0C348.4 505.4 344.2 506.1 330.8 508.2C328.3 508.6 322.7 509.5 318.4 510.2C301.4 513.0 294.6 514.1 276.8 517.0C266.6 518.7 257.1 520.3 255.8 520.5C253.3 520.9 237.7 523.6 226.5 525.6C223.3 526.1 219.6 526.8 218.2 527.0C216.9 527.2 213.7 527.8 211.2 528.2C205.6 529.3 197.6 530.7 191.8 531.7C189.3 532.1 184.8 533.0 181.8 533.5C178.7 534.1 173.3 535.1 169.8 535.8C161.6 537.3 143.6 540.7 135.8 542.2C119.9 545.3 116.4 546.0 111.5 546.7C77.9 551.5 58.3 544.5 58.3 527.5C58.2 520.3 60.8 517.0 69.8 512.5C78.8 508.1 105.7 500.6 133.5 495.0C134.7 494.8 139.0 493.9 143.0 493.0C147.0 492.2 154.1 490.7 158.8 489.8C163.4 488.8 176.1 486.2 187.0 484.0C197.9 481.8 207.9 479.7 209.2 479.5C210.6 479.2 216.1 478.1 221.5 477.0C226.9 475.9 236.8 473.9 243.5 472.5C250.2 471.2 260.1 469.1 265.5 468.0C270.9 466.9 276.8 465.6 278.8 465.3C280.7 464.9 284.9 464.0 288.2 463.3C291.6 462.6 295.9 461.6 298.0 461.2C300.1 460.8 303.1 460.1 304.8 459.7C307.3 459.2 325.4 455.2 331.0 454.0C334.0 453.4 349.0 450.0 354.5 448.7C357.4 448.1 362.9 446.8 366.8 446.0C401.1 438.4 413.2 433.9 429.0 423.1C453.7 406.1 453.4 384.2 428.2 370.2C416.9 363.8 391.5 355.9 376.0 354.0C373.9 353.7 370.9 353.3 369.2 353.0C367.6 352.7 362.6 352.0 358.2 351.3C351.0 350.1 346.7 349.4 339.0 348.0C337.5 347.7 333.6 347.0 330.2 346.5C320.6 344.8 316.8 344.1 306.5 342.2C302.8 341.6 294.8 340.1 285.8 338.5C284.4 338.3 281.2 337.7 278.8 337.3C276.3 336.8 273.1 336.2 271.8 336.0C270.4 335.8 266.7 335.1 263.5 334.6C260.3 334.0 254.4 333.0 250.2 332.3C246.1 331.6 240.8 330.6 238.5 330.2C226.6 328.2 219.4 327.0 211.0 325.8C194.6 323.3 188.6 322.4 183.5 321.7C172.1 320.2 158.9 318.6 152.5 318.0C105.5 313.6 84.0 302.4 84.0 282.3C84.0 271.4 91.2 262.6 102.2 259.8C108.1 258.3 120.7 259.0 151.0 262.7C154.4 263.1 157.9 263.6 158.8 263.7C159.6 263.9 163.1 264.3 166.5 264.8C169.9 265.2 174.1 265.7 175.8 266.0C177.4 266.3 181.2 266.8 184.2 267.3C196.3 269.0 213.7 271.7 218.5 272.5C220.0 272.8 223.4 273.3 226.0 273.7C228.6 274.1 235.7 275.3 241.8 276.3C247.8 277.2 254.9 278.4 257.5 278.8C260.1 279.2 263.6 279.7 265.2 280.0C269.2 280.6 277.7 281.8 285.8 282.7C289.3 283.2 294.1 283.7 296.2 284.0C298.4 284.3 303.3 284.8 307.0 285.3C313.7 286.0 326.5 287.6 333.2 288.5C335.2 288.7 339.1 289.3 342.0 289.8C344.9 290.2 348.6 290.8 350.2 291.0C351.9 291.3 355.5 291.8 358.2 292.2C362.7 292.9 371.3 294.1 381.2 295.5C416.8 300.3 442.1 299.4 452.9 292.9C469.1 283.1 468.6 264.0 451.8 252.8C438.7 244.1 420.5 238.7 372.0 229.0C269.3 208.4 233.0 197.8 220.9 184.8C217.1 180.8 215.7 170.8 218.3 167.2C222.0 162.0 237.4 160.7 255.8 164.1C258.8 164.6 262.4 165.2 263.8 165.5C266.9 166.0 303.3 173.3 306.2 174.0C307.3 174.3 311.1 175.0 314.5 175.8C321.2 177.2 326.6 178.3 341.0 181.5C355.6 184.7 360.1 185.8 378.2 190.3C392.6 193.8 400.7 196.1 423.0 202.8C435.9 206.6 463.0 213.8 471.2 215.5C513.0 224.1 539.7 227.0 592.8 228.5C641.3 229.9 673.4 231.8 697.5 234.7C700.9 235.1 704.9 235.6 706.2 235.8C707.6 235.9 710.0 236.3 711.5 236.5C713.0 236.8 716.6 237.3 719.5 237.7C745.0 241.5 757.7 245.2 776.8 254.5C804.2 267.8 826.7 285.9 838.4 304.2C843.9 312.8 848.8 315.3 854.8 312.6C864.9 307.9 862.1 296.9 845.7 276.7C825.5 251.7 780.9 226.4 745.0 219.4C718.2 214.2 691.5 210.9 660.8 209.0C656.6 208.7 651.8 208.4 650.0 208.2C646.2 207.9 627.1 207.1 606.8 206.5C565.7 205.2 556.8 204.8 538.8 203.2C517.9 201.4 496.2 198.1 477.0 193.8C475.2 193.4 472.2 192.7 470.2 192.3C466.8 191.6 455.8 188.8 450.5 187.3C449.0 186.9 447.2 186.4 446.5 186.2C444.2 185.6 429.8 181.4 427.4 180.7C426.1 180.3 423.9 179.7 422.6 179.3C421.3 178.9 416.8 177.5 412.5 176.3C402.4 173.2 399.5 172.5 385.5 169.0C373.7 166.1 369.5 165.0 359.2 162.7C356.2 162.0 352.9 161.2 351.8 161.0C348.7 160.3 343.7 159.2 339.5 158.3C337.4 157.8 334.9 157.2 333.8 157.0C329.2 156.0 324.4 155.0 318.6 153.8C311.0 152.2 302.2 150.4 294.6 148.8C291.4 148.1 286.8 147.2 284.5 146.7C282.2 146.3 277.6 145.4 274.2 144.8C255.8 141.2 249.7 140.3 240.0 139.7C211.2 138.1 193.4 151.9 194.6 175.0C196.0 199.8 213.2 213.4 260.7 226.8C264.0 227.7 267.5 228.7 268.5 229.0C284.8 233.7 316.2 240.6 366.8 250.7C400.3 257.5 412.1 260.3 425.0 264.8C433.5 267.7 442.0 272.3 441.2 273.5C439.9 275.7 411.6 276.8 399.0 275.1C396.4 274.8 390.5 274.0 385.9 273.5C381.2 272.9 375.3 272.1 372.6 271.7C369.9 271.3 366.2 270.8 364.2 270.5C362.3 270.2 358.6 269.7 356.0 269.3C353.4 268.8 348.1 268.1 344.2 267.5C340.4 267.0 335.8 266.3 334.0 266.0C332.2 265.8 327.8 265.2 324.2 264.8C317.7 264.0 315.4 263.7 303.0 262.2C285.6 260.2 282.1 259.8 271.2 258.2C265.3 257.4 262.5 257.0 245.8 254.3C239.7 253.3 231.4 251.9 227.2 251.3C223.1 250.6 216.0 249.5 211.5 248.8C207.0 248.1 201.9 247.3 200.2 247.0C198.6 246.7 195.8 246.3 194.0 246.0C192.2 245.8 187.6 245.1 183.8 244.6C179.9 244.0 172.5 243.0 167.2 242.3C162.0 241.6 156.1 240.8 154.0 240.5C149.5 239.9 142.9 239.1 136.8 238.5C134.3 238.3 129.8 237.8 126.8 237.5C95.2 234.1 75.5 242.3 65.9 263.0C52.7 291.2 68.4 319.5 103.9 331.6C116.7 335.9 126.0 337.7 152.8 340.5C161.0 341.4 170.0 342.5 173.8 343.0C175.7 343.3 179.7 343.8 182.8 344.3C192.5 345.6 200.9 346.9 214.5 349.0C219.9 349.9 226.2 350.9 228.5 351.3C230.8 351.6 236.0 352.5 240.0 353.2C244.0 353.9 250.5 355.0 254.5 355.7C266.6 357.8 276.0 359.5 281.5 360.5C284.4 361.0 290.0 362.0 294.0 362.8C298.0 363.5 302.4 364.3 303.8 364.5C305.1 364.8 308.7 365.4 311.8 366.0C314.8 366.5 319.8 367.4 323.0 367.9C332.3 369.6 349.3 372.5 355.8 373.5C362.4 374.6 366.3 375.2 372.2 376.2C374.4 376.6 377.8 377.2 379.8 377.5C400.7 381.1 424.5 391.1 424.5 396.3C424.5 400.3 406.6 412.0 395.0 415.6C386.0 418.4 377.1 420.7 363.8 423.7C362.1 424.1 358.7 424.9 356.2 425.4C353.8 426.0 348.6 427.2 344.8 428.0C340.9 428.9 335.4 430.1 332.5 430.8C327.7 431.9 321.1 433.3 311.8 435.3C309.8 435.7 307.4 436.3 306.2 436.5C305.1 436.7 302.7 437.3 300.8 437.7C298.8 438.1 294.7 439.0 291.5 439.7C288.3 440.4 283.0 441.5 279.6 442.2C276.3 442.9 270.9 444.1 267.6 444.7C264.4 445.4 259.5 446.4 256.8 447.0C247.8 448.8 227.6 452.9 207.5 457.0C190.0 460.6 173.6 463.9 158.2 467.0C155.5 467.6 150.6 468.6 147.4 469.3C144.1 469.9 138.7 471.1 135.4 471.8C66.3 486.3 47.2 494.1 39.3 511.1C28.7 534.1 41.2 559.0 67.4 567.2C83.3 572.2 101.4 571.7 133.2 565.5C140.1 564.2 150.6 562.1 156.5 561.0C162.4 559.9 169.6 558.5 172.5 558.0C175.4 557.4 179.0 556.8 180.5 556.5C182.0 556.3 185.2 555.7 187.5 555.3C189.8 554.8 193.6 554.1 195.8 553.8C197.9 553.4 201.1 552.8 202.8 552.5C204.4 552.2 207.6 551.6 209.8 551.3C211.9 550.9 217.0 550.0 221.0 549.3C227.8 548.0 231.6 547.4 249.8 544.3C261.9 542.2 266.1 541.4 269.0 541.0C271.9 540.6 279.0 539.4 291.5 537.2C297.7 536.2 308.1 534.5 321.0 532.5C322.8 532.2 325.5 531.7 327.0 531.5C328.5 531.2 332.0 530.7 334.8 530.2C337.5 529.8 341.1 529.3 342.8 529.0C344.4 528.7 347.9 528.2 350.5 527.8C365.2 525.4 380.9 524.9 387.7 526.5C395.5 528.3 398.3 530.7 394.9 532.7C382.3 540.0 370.5 545.9 357.0 551.7C352.7 553.5 348.8 555.2 348.2 555.5C346.5 556.4 331.9 562.1 325.8 564.3C322.4 565.5 318.3 567.1 316.5 567.7C300.1 573.8 257.8 587.3 243.8 591.0C242.9 591.2 236.6 593.0 229.8 594.9C222.9 596.8 212.8 599.6 207.2 601.0C179.8 608.1 172.6 610.5 160.7 616.2C133.6 629.4 123.0 650.5 131.8 673.8C141.1 698.7 168.8 706.4 211.0 695.8C217.6 694.1 219.5 693.6 232.5 689.8C247.0 685.5 275.4 676.4 297.8 668.8C311.3 664.2 338.0 654.8 351.5 650.0C354.7 648.8 357.8 647.7 358.5 647.5C359.2 647.3 361.6 646.4 363.8 645.6C365.9 644.8 371.2 642.8 375.5 641.2C379.8 639.7 385.0 637.8 387.1 637.0C390.6 635.6 393.0 635.1 393.0 635.7C393.0 635.9 388.5 644.1 366.4 683.9C362.9 690.3 359.5 696.7 358.9 698.1C356.7 703.8 358.7 709.7 364.0 712.7L366.8 714.2L390.5 714.1C414.7 714.0 440.0 714.9 464.5 716.8C469.9 717.2 477.6 717.7 481.8 718.0C490.9 718.6 496.3 719.2 500.2 720.3C515.3 724.3 526.5 747.9 527.7 778.0C528.1 787.8 528.0 788.1 524.3 784.5C513.0 773.4 501.7 772.4 484.2 780.8C476.4 784.5 474.4 784.9 469.9 783.8C460.6 781.4 453.4 777.7 438.5 767.8C423.0 757.4 418.8 755.4 410.7 754.0C407.0 753.3 398.9 753.6 396.0 754.5C390.8 756.1 389.0 756.8 386.0 758.4C382.9 760.1 376.3 764.4 370.8 768.5C369.4 769.5 365.7 772.1 362.5 774.2C359.3 776.4 355.1 779.3 353.0 780.8C320.4 803.1 315.7 807.7 315.8 817.0C315.9 829.8 325.8 835.0 361.8 841.0C366.7 841.8 372.1 842.7 373.8 843.0C377.0 843.5 384.9 844.6 391.2 845.5C393.4 845.7 397.1 846.2 399.2 846.5C444.2 852.3 493.2 846.3 523.0 831.3C527.5 829.0 527.0 828.9 530.1 833.3C531.6 835.3 533.6 838.2 534.6 839.6C537.3 843.1 537.2 843.2 528.0 852.7C508.4 872.9 486.8 883.9 456.2 889.1C450.9 890.0 429.7 890.0 424.2 889.1C399.0 884.9 381.4 877.2 363.0 862.6C360.1 860.3 356.8 858.0 355.6 857.4C346.0 853.3 337.1 863.0 341.8 872.4C346.4 881.7 378.8 900.9 399.2 906.5C400.1 906.7 402.0 907.3 403.6 907.7C406.3 908.4 413.2 909.9 418.2 910.8C427.7 912.5 443.6 912.9 454.0 911.8ZM416.0 825.5C409.4 825.1 401.7 824.3 395.5 823.5C386.8 822.3 384.5 822.0 380.0 821.3C360.7 818.3 345.8 815.5 344.9 814.6C344.4 814.1 347.5 811.7 363.6 800.6C368.1 797.5 377.0 791.3 383.5 786.8C404.1 772.6 406.1 772.5 425.5 786.0C445.3 799.7 461.4 806.6 473.8 806.6C480.6 806.6 483.8 805.7 493.2 801.2C504.3 796.0 505.9 796.3 511.8 804.2C516.0 809.9 516.0 809.9 510.2 812.6C498.0 818.3 485.7 821.5 462.2 825.0C457.4 825.7 424.8 826.1 416.0 825.5ZM595.0 765.5C584.9 760.1 583.7 745.9 591.9 730.5C597.3 720.3 611.9 702.2 622.8 692.0C624.4 690.5 628.5 686.7 631.8 683.6C641.3 674.4 653.4 664.1 664.2 655.7C686.4 638.7 695.5 623.1 695.5 602.2C695.5 578.8 682.2 562.6 657.5 555.8C636.7 550.1 600.3 549.1 566.8 553.3C553.7 554.9 551.4 555.6 513.5 568.5C502.9 572.1 492.7 575.6 490.8 576.2C488.8 576.9 485.0 578.2 482.2 579.2C470.3 583.4 456.7 588.1 455.5 588.5C454.8 588.7 452.0 589.7 449.3 590.7C444.2 592.6 443.0 592.8 443.0 592.1C443.0 591.7 453.2 573.2 481.9 521.5C486.8 512.6 492.3 502.8 493.9 499.8C495.6 496.8 497.0 494.2 497.0 494.2C497.0 494.1 497.5 493.1 498.2 492.1C498.8 491.1 500.1 488.8 501.1 487.0C502.1 485.2 505.0 479.8 507.7 475.0C510.4 470.2 513.3 465.0 514.1 463.5C515.0 462.0 515.9 460.3 516.2 459.7C516.6 459.2 519.2 454.6 522.0 449.5C528.0 438.7 536.9 422.9 542.9 412.2C545.2 408.1 547.8 403.5 548.7 402.0C549.5 400.5 551.1 397.6 552.3 395.6C553.5 393.6 554.5 391.9 554.5 391.8C554.5 391.7 556.0 389.1 557.8 386.0C559.5 383.0 561.0 380.4 561.0 380.3C561.0 379.7 574.2 358.0 577.6 352.8C610.9 302.7 660.6 283.0 720.5 296.3C722.6 296.7 725.1 297.3 726.2 297.5C739.7 300.3 762.1 310.4 772.9 318.4C786.8 328.7 802.0 351.1 800.9 359.8C800.7 361.2 801.1 361.4 792.6 356.0C769.8 341.5 746.8 334.2 716.2 331.7C675.0 328.4 639.9 336.8 609.2 357.4C586.9 372.5 581.2 384.0 588.7 398.8C598.0 417.2 636.5 435.8 675.0 440.5C685.8 441.8 688.8 442.0 696.0 442.0C738.8 442.0 786.6 424.8 807.1 402.1C808.2 400.9 809.3 400.0 809.7 400.0C811.6 400.0 822.0 415.4 826.7 425.1C831.9 436.1 834.2 445.6 837.0 466.6C837.7 471.7 837.6 491.6 837.0 497.0C833.5 525.5 826.0 547.9 813.2 568.5C808.3 576.5 797.8 589.4 779.8 609.7C775.9 614.0 771.5 619.0 770.0 620.7C764.6 627.0 748.3 644.9 738.0 656.0C726.9 668.0 713.3 681.2 704.7 688.5C694.5 697.1 679.4 711.0 668.2 722.0C652.9 737.2 642.6 745.2 629.2 752.5C627.6 753.4 626.0 754.3 625.8 754.5C623.7 756.1 607.0 764.4 603.6 765.6C600.1 766.7 597.3 766.7 595.0 765.5ZM237.2 441.1C240.5 438.8 241.6 436.2 241.9 430.3C242.2 422.5 241.6 423.2 247.6 422.8C250.4 422.7 255.6 422.2 259.0 421.8C266.2 420.9 265.5 420.5 267.2 426.2C270.0 435.6 275.9 439.2 282.5 435.9C287.5 433.4 288.9 428.5 287.0 420.8C285.7 415.8 285.6 416.0 289.9 414.6C292.6 413.6 297.5 411.7 304.1 408.8L305.9 408.0L308.5 412.4C314.3 421.9 318.5 424.3 324.6 421.8C331.4 419.0 332.2 411.9 326.9 403.1L323.9 398.0L326.4 395.3C331.7 389.5 330.9 381.3 324.7 377.7C319.9 374.9 316.1 375.5 308.1 380.4C260.2 409.6 202.8 405.7 159.6 370.5C151.8 364.1 150.5 363.1 148.5 362.5C136.1 358.8 129.0 372.7 138.3 382.5C141.5 385.9 141.7 385.0 137.0 391.0C131.6 398.0 132.5 405.5 139.2 408.6C144.6 411.0 148.9 409.3 154.7 402.2C156.6 400.0 158.3 398.3 158.5 398.4C158.7 398.4 161.0 399.7 163.5 401.3C166.1 402.8 170.8 405.4 174.1 407.0C177.3 408.7 180.0 410.2 180.0 410.4C180.0 410.7 179.1 412.9 177.9 415.3C173.4 424.8 176.3 432.6 184.6 433.4C189.9 433.9 192.9 431.3 197.3 422.4C199.8 417.3 200.0 417.1 203.0 418.0C205.8 418.8 212.9 420.3 217.4 421.0C219.6 421.4 221.5 421.9 221.5 422.2C221.6 422.5 221.5 425.4 221.5 428.6C221.4 435.0 222.0 437.1 224.4 439.7C227.8 443.3 233.2 443.9 237.2 441.1ZM694.5 415.5C677.9 411.2 668.3 397.0 671.8 382.0C678.2 354.7 716.0 350.8 728.2 376.2C738.9 398.4 718.8 421.8 694.5 415.5ZM648.0 411.5C631.1 406.0 619.0 399.5 611.6 392.2C607.5 388.1 607.5 387.5 612.1 383.3C620.9 375.2 638.0 365.5 651.9 360.7C656.5 359.1 656.6 359.2 654.1 363.9C646.6 378.2 646.1 395.9 653.0 409.6C655.4 414.2 655.7 414.1 648.0 411.5ZM749.7 409.7C756.2 393.7 755.3 376.5 747.2 362.8C745.1 359.2 745.2 359.1 749.1 360.2C760.3 363.3 777.7 372.1 789.0 380.5C793.8 384.1 793.8 383.7 789.4 388.0C781.9 395.6 770.7 402.5 757.0 407.9C749.8 410.7 749.3 410.8 749.7 409.7Z';
	var COL = { malva: '#9a7183', salvia: '#a8b594', agua: '#72a09e', pizarra: '#6a7584', oro: '#c5a36a', terracota: '#c77f6b', tinta: '#232326', papel: '#fbf8f3', arena: '#e3d3c4' };
	var CX = 640, CY = 295;

	// Composition de départ : [couleur, opacité, contour].
	var ESCENA = [
		['arena', .75, [[610, 290], [700, 235], [790, 250], [810, 330], [730, 400], [640, 385]]],
		['salvia', .88, [[372, 385], [388, 305], [440, 252], [505, 262], [560, 330], [622, 400], [642, 490], [612, 570], [560, 660], [470, 640], [405, 520]]],
		['malva', .88, [[520, 240], [545, 155], [620, 104], [712, 86], [802, 108], [858, 175], [866, 250], [800, 284], [700, 272], [622, 302], [566, 346], [528, 318]]],
		['salvia', .5, [[690, -60], [790, -90], [870, 20], [962, 92], [1006, 190], [985, 285], [930, 290], [905, 200], [860, 130], [765, 112], [690, 40]]],
		['agua', .9, [[752, 288], [776, 236], [848, 194], [918, 160], [958, 200], [950, 290], [900, 346], [832, 362], [776, 342]]],
		['oro', .5, [[1040, 100], [1110, 92], [1184, 140], [1236, 220], [1246, 330], [1160, 402], [1062, 382], [1010, 300]]],
		['malva', .74, [[850, -80], [1000, -110], [1112, -50], [1100, 50], [1044, 130], [1034, 220], [992, 262], [962, 200], [942, 120], [882, 60]]],
		['terracota', .88, [[796, 520], [812, 430], [852, 350], [930, 300], [1000, 306], [1036, 370], [1030, 460], [960, 545], [885, 625], [812, 610]]],
		['oro', .88, [[590, 610], [640, 530], [688, 452], [735, 434], [771, 480], [760, 555], [712, 660], [620, 690]]],
		['malva', .88, [[868, 660], [880, 520], [930, 424], [1020, 390], [1120, 420], [1184, 520], [1160, 680], [1000, 740]]],
		['pizarra', .9, [[965, 670], [1022, 552], [1112, 482], [1222, 470], [1345, 500], [1380, 700], [1100, 760]]],
		['agua', .9, [[1186, 486], [1240, 420], [1340, 386], [1420, 500], [1310, 570]]],
		['salvia', .88, [[1236, 210], [1300, 150], [1400, 190], [1390, 370], [1276, 336]]]
	];
	var HILOS = [
		[[-60, 740], [40, 660], [150, 576], [300, 502], [430, 487], [560, 512], [700, 549], [800, 540], [872, 490], [918, 402], [978, 300], [1026, 180], [1030, 60], [990, -80]],
		[[872, 680], [890, 560], [945, 470], [1040, 418], [1150, 404], [1300, 440]]
	];
	// Silhouettes posées par l'outil « Formas » (unités locales, rayon ≈ 1).
	var MOLDES = [
		[[-1, .1], [-.7, -.7], [0, -.95], [.75, -.6], [.95, .15], [.45, .8], [-.35, .9]],
		[[-.95, .5], [-.8, -.3], [-.2, -.9], [.55, -.95], [.8, -.35], [.3, .1], [.35, .75], [-.3, 1]],
		[[-1, -.2], [-.4, -.7], [.3, -.45], [.9, -.6], [1.05, .1], [.5, .55], [-.1, .4], [-.7, .65]],
		[[-.5, -1], [.2, -.9], [.6, -.3], [.45, .4], [.7, .95], [0, 1.1], [-.6, .7], [-.4, 0]]
	];

	var seccion = document.querySelector('.m-taller');
	if (!seccion) { return; }
	var lienzo = seccion.querySelector('.m-lienzo'), ctx = lienzo.getContext('2d'), escena = lienzo.parentNode;
	var vivo = capaNueva(), alto = capaNueva(), cara = capaNueva();
	var aro = document.createElement('div'); aro.className = 'm-anillo'; aro.hidden = true; aro.appendChild(document.createElement('i')); escena.appendChild(aro);
	var panel = seccion.querySelector('.m-panel'), aviso = seccion.querySelector('.m-aviso');
	var rostro = new Path2D(ROSTRO), tintes = hacerTintes();
	var fino = window.matchMedia('(hover: hover) and (pointer: fine)').matches, abajo = window.matchMedia('(max-width: 1000px)');

	var obra = [], pasado = [], sel = null, actual = null, gesto = null;
	var util = 'pincel', color = 'malva', estilo = 'papel', molde = 0;
	var dedos = {}, caja = null, marco = null, libre = 0;
	var w = 0, h = 0, dpr = 1, S = 1, ox = 0, oy = 0, creando = false, conRostro = true, muestra = false, pendiente = false, inicio = 0, medida = '';

	function capaNueva() {
		var c = document.createElement('canvas'); c.className = 'm-capa'; c.setAttribute('aria-hidden', 'true'); escena.appendChild(c);
		return c.getContext('2d');
	}

	/* ---------- Géométrie ---------- */
	function centrar(pts) {
		var x0 = 1e9, y0 = 1e9, x1 = -1e9, y1 = -1e9;
		pts.forEach(function (p) { x0 = Math.min(x0, p[0]); x1 = Math.max(x1, p[0]); y0 = Math.min(y0, p[1]); y1 = Math.max(y1, p[1]); });
		var cx = (x0 + x1) / 2, cy = (y0 + y1) / 2, r = 0;
		var loc = pts.map(function (p) { r = Math.max(r, Math.hypot(p[0] - cx, p[1] - cy)); return [p[0] - cx, p[1] - cy]; });
		return { x: cx, y: cy, r: r, pts: loc };
	}
	// Courbe souple (Catmull-Rom) passant par les points.
	function curva(pts, cerrada) {
		var p = new Path2D(), n = pts.length, i;
		var en = function (k) { return cerrada ? pts[(k + n) % n] : pts[Math.max(0, Math.min(n - 1, k))]; };
		p.moveTo(pts[0][0], pts[0][1]);
		for (i = 0; i < (cerrada ? n : n - 1); i++) {
			var a = en(i - 1), b = en(i), c = en(i + 1), d = en(i + 2);
			p.bezierCurveTo(b[0] + (c[0] - a[0]) / 6, b[1] + (c[1] - a[1]) / 6, c[0] - (d[0] - b[0]) / 6, c[1] - (d[1] - b[1]) / 6, c[0], c[1]);
		}
		if (cerrada) { p.closePath(); }
		return p;
	}
	// Trait à main levée : arcs d'un milieu à l'autre. `desde` = premier point pas encore dessiné ; `fin` = va jusqu'au bout.
	function trazo(pts, desde, fin) {
		var p = new Path2D(), n = pts.length, i = Math.max(1, desde), a = pts[i - 1], b = pts[i];
		if (i === 1) { p.moveTo(a[0], a[1]); } else { p.moveTo((a[0] + b[0]) / 2, (a[1] + b[1]) / 2); }
		for (; i < n - 1; i++) { a = pts[i]; b = pts[i + 1]; p.quadraticCurveTo(a[0], a[1], (a[0] + b[0]) / 2, (a[1] + b[1]) / 2); }
		if (fin) { p.lineTo(pts[n - 1][0], pts[n - 1][1]); }
		return p;
	}
	// Lisse un tracé fait à la main (moyenne glissante), pour des bords francs et souples.
	function alisar(pts, cerrada) {
		var p = pts.length > 4 ? [pts[0]].concat(pts.slice(2)) : pts, n = p.length;
		var v = Math.min(cerrada ? 3 : 1, Math.floor(n / 8));
		if (!v) { return p; }
		return p.map(function (q, i) {
			if (!cerrada && (i === 0 || i === n - 1)) { return q; }
			var x = 0, y = 0, k = 0;
			for (var j = -v; j <= v; j++) { var o = p[cerrada ? (i + j + n) % n : Math.max(0, Math.min(n - 1, i + j))]; x += o[0]; y += o[1]; k++; }
			return [x / k, y / k];
		});
	}
	function forma(col, alfa, pts) {
		var c = centrar(pts);
		return { k: 'forma', c: col, a: alfa, x: c.x, y: c.y, r: c.r, e: 1, g: 0, camino: curva(c.pts, true) };
	}
	function escenaInicial() {
		return ESCENA.map(function (f) { return forma(f[0], f[1], f[2]); })
			.concat(HILOS.map(function (p) { return { k: 'trazo', s: 'hilo', c: 'tinta', camino: curva(p, false) }; }));
	}
	function azar(semilla) { return function () { semilla = (semilla * 16807) % 2147483647; return semilla / 2147483647; }; }

	/* ---------- Dessin ---------- */
	// Une petite tuile de papier grainé par couleur : le grain est dans l'encre, plus besoin de repasser sur toute la toile.
	function hacerTintes() {
		var t = 160, res = {};
		Object.keys(COL).forEach(function (k) {
			var c = document.createElement('canvas'); c.width = c.height = t;
			var x = c.getContext('2d'), r = azar(77); x.fillStyle = COL[k]; x.fillRect(0, 0, t, t);
			var d = x.getImageData(0, 0, t, t);
			for (var i = 0; i < d.data.length; i += 4) { var v = r() > .5 ? 255 : 40, a = r() * 22 / 255; for (var j = 0; j < 3; j++) { d.data[i + j] += (v - d.data[i + j]) * a; } }
			x.putImageData(d, 0, 0); res[k] = x.createPattern(c, 'repeat');
		});
		return res;
	}
	function tinte(col, e) { var m = 1 / (1.4 * S * (e || 1)); tintes[col].setTransform(new DOMMatrix([m, 0, 0, m, 0, 0])); return tintes[col]; }
	// Un trait, en entier ou seulement son dernier morceau (chemin `camino`, points à partir de `desde`).
	function pintarTrazo(x, el, camino, desde) {
		var i, j;
		x.lineCap = x.lineJoin = 'round'; x.strokeStyle = x.fillStyle = tinte(el.c);
		if (el.s === 'goma') { x.globalCompositeOperation = 'destination-out'; x.strokeStyle = '#000'; x.lineWidth = 46; x.stroke(camino); }
		else if (el.s === 'linea') { x.lineWidth = 7; x.stroke(camino); }
		else if (el.s === 'carbon') {
			// Fusain : un faisceau de fines lignes décalées.
			var r = azar(el.z); x.globalAlpha = .55; x.lineCap = 'butt';
			for (i = 0; i < 9; i++) {
				x.lineWidth = .8 + r() * 2.2; var dx = (r() - .5) * 26, dy = (r() - .5) * 26;
				x.translate(dx, dy); x.stroke(camino); x.translate(-dx, -dy);
			}
		} else {
			x.beginPath();
			for (i = desde || 0; i < el.pts.length; i++) {
				var q = azar(el.z + i * 7919);
				for (q(), j = 0; j < 7; j++) {
					var an = q() * 6.283, ra = Math.sqrt(q()) * 34, ta = .8 + q() * 2.4;
					var px = el.pts[i][0] + Math.cos(an) * ra, py = el.pts[i][1] + Math.sin(an) * ra;
					x.moveTo(px + ta, py); x.arc(px, py, ta, 0, 6.283);
				}
			}
			x.fill();
		}
	}
	function pintarElemento(x, el, t) {
		x.save();
		if (el.k === 'forma') {
			t = t === undefined ? 1 : t;
			var e = el.e * (.72 + .28 * t);
			x.globalAlpha = el.a * t;
			x.translate(el.x, el.y); x.rotate(el.g); x.scale(e, e);
			x.fillStyle = tinte(el.c, e); x.fill(el.camino);
		} else if (el.s === 'hilo') {
			if (t !== undefined) { x.globalAlpha = t; }
			x.lineCap = 'round'; x.strokeStyle = COL[el.c]; x.lineWidth = 1.6; x.stroke(el.camino);
		} else if (el.s === 'papel') {
			x.globalAlpha = .9; x.fillStyle = tinte(el.c);
			if (el.pts.length > 2) { x.fill(el.camino || curva(alisar(el.pts, true), true)); } else { x.beginPath(); x.arc(el.pts[0][0], el.pts[0][1], 16, 0, 7); x.fill(); }
		} else { pintarTrazo(x, el, el.camino); }
		x.restore();
	}
	function poner(x, k) { x.setTransform(S * k, 0, 0, S * k, ox * k, oy * k); }
	function pintarRostro(x, alfa) {
		x.save(); x.globalAlpha = alfa; x.translate(430, 48); x.scale(.478, .478); x.fillStyle = '#141416'; x.fill(rostro, 'evenodd'); x.restore();
	}
	function limpiar(x) { x.setTransform(1, 0, 0, 1, 0, 0); x.clearRect(0, 0, x.canvas.width, x.canvas.height); }
	function pintarLista(x, lista) { limpiar(x); poner(x, dpr); lista.forEach(function (el) { pintarElemento(x, el); }); }
	function rehacer() { pintarLista(ctx, obra); guardarVivo(); guardarAlto(); }
	function guardarVivo() { caja = null; vivo.canvas.style.display = 'none'; }
	function guardarAlto() { alto.canvas.style.display = 'none'; }
	// La toile vive ne couvre que l'élément en cours (rectangle en px, agrandi par pas de 160) : le navigateur n'a que ça à rafraîchir.
	// Renvoie true si elle vient de changer de taille, donc d'être vidée.
	function encuadrar(x0, y0, x1, y1) {
		var q = 160, b = [x0 * S + ox, y0 * S + oy, x1 * S + ox, y1 * S + oy];
		b = [Math.max(0, Math.floor(b[0] / q) * q), Math.max(0, Math.floor(b[1] / q) * q), Math.min(Math.ceil(w / q) * q, Math.ceil(b[2] / q) * q), Math.min(Math.ceil(h / q) * q, Math.ceil(b[3] / q) * q)];
		if (caja) { b = [Math.min(b[0], caja[0]), Math.min(b[1], caja[1]), Math.max(b[2], caja[2]), Math.max(b[3], caja[3])]; if (b.join() === caja.join()) { return false; } }
		b[2] = Math.max(b[2], b[0] + q); b[3] = Math.max(b[3], b[1] + q);
		caja = b; medirVivo(b[2] - b[0], b[3] - b[1], b[0], b[1]);
		return true;
	}
	function medirVivo(an, al, x, y) {
		var c = vivo.canvas;
		c.width = Math.ceil(an * dpr); c.height = Math.ceil(al * dpr);
		c.style.width = c.width / dpr + 'px'; c.style.height = c.height / dpr + 'px'; c.style.display = 'block';
		c.style.transform = 'translate(' + x + 'px,' + y + 'px)';
	}
	function ponerVivo() { vivo.setTransform(S * dpr, 0, 0, S * dpr, (ox - caja[0]) * dpr, (oy - caja[1]) * dpr); }
	function fijarVivo() { if (caja) { ctx.setTransform(1, 0, 0, 1, 0, 0); ctx.drawImage(vivo.canvas, caja[0] * dpr, caja[1] * dpr); } guardarVivo(); }
	function gomas(x, lista) { lista.forEach(function (el) { if (el.s === 'goma') { pintarElemento(x, el); } }); }
	// Avant de déplacer une forme : ce qui est derrière va dans lienzo, ce qui est devant dans alto.
	function separar() {
		var i = obra.indexOf(sel), encima = obra.slice(i + 1);
		pintarLista(ctx, obra.slice(0, i)); gomas(ctx, encima);
		if (encima.length) { alto.canvas.style.display = 'block'; pintarLista(alto, encima); }
		gesto.gomas = encima.filter(function (el) { return el.s === 'goma'; }); gesto.alto = encima.length > 0;
	}
	// La forme déplacée est une petite toile que le navigateur fait glisser ; on ne la redessine que si elle tourne, change de taille ou croise un coup de gomme.
	function pintarSel() {
		var r = Math.ceil(sel.r * sel.e * S * 1.02 + 3), lado = Math.ceil(2 * r / 96) * 96, m = lado / 2, c = vivo.canvas;
		var x = Math.round((sel.x * S + ox - m) * dpr) / dpr, y = Math.round((sel.y * S + oy - m) * dpr) / dpr, clave = [sel.e, sel.g, sel.c, lado].join();
		if (gesto.lado !== lado) { gesto.lado = lado; medirVivo(lado, lado, x, y); gesto.clave = ''; }
		c.style.transform = 'translate(' + x + 'px,' + y + 'px)';
		if (gesto.clave !== clave || gesto.gomas.length) {
			gesto.clave = clave; limpiar(vivo);
			vivo.setTransform(S * dpr, 0, 0, S * dpr, (ox - x) * dpr, (oy - y) * dpr);
			pintarElemento(vivo, sel); gomas(vivo, gesto.gomas);
		}
	}
	function pintarActual(fin) {
		var el = actual, n = el.pts.length, m = 40;
		if (n <= el.hecho && !fin) { return; }
		if (el.s === 'goma') { poner(ctx, dpr); ctx.save(); pintarTrazo(ctx, el, trazo(el.pts, el.hecho, fin)); ctx.restore(); el.hecho = n - 1; return; }
		var u = el.pts.slice(Math.max(0, el.hecho - 2)), xs = u.map(function (p) { return p[0]; }), ys = u.map(function (p) { return p[1]; });
		if (encuadrar(Math.min.apply(0, xs) - m, Math.min.apply(0, ys) - m, Math.max.apply(0, xs) + m, Math.max.apply(0, ys) + m)) { el.hecho = 0; }
		if (el.s === 'papel') { limpiar(vivo); ponerVivo(); pintarElemento(vivo, el); el.hecho = n; return; }
		ponerVivo(); vivo.save();
		pintarTrazo(vivo, el, el.s === 'puntos' ? null : trazo(el.pts, el.hecho, fin), el.hecho);
		vivo.restore();
		el.hecho = el.s === 'puntos' ? n : n - 1;
	}
	function pedir() { if (!pendiente) { pendiente = true; requestAnimationFrame(cuadro); } }
	function suave(t) { t = Math.max(0, Math.min(1, t)); return 1 - Math.pow(1 - t, 3); }
	function cuadro(ahora) {
		pendiente = false;
		if (inicio) {
			// Ouverture : les formes se posent l'une après l'autre, une seule fois.
			var t = ahora - inicio;
			limpiar(ctx); poner(ctx, dpr);
			obra.forEach(function (el, i) { pintarElemento(ctx, el, suave((t - i * 70) / 1100)); });
			cara.canvas.style.opacity = suave((t - 500) / 1100);
			if (t >= 1100 + obra.length * 70) { terminar(); rehacer(); }
			pedir();
		} else if (gesto && gesto.tipo !== 'trazo') { pintarSel(); } else if (actual) { pintarActual(false); }
		anillo();
	}
	function radio(f) { return Math.max(30, Math.min(f.r * f.e * .5, 120)); }
	function asa(f) { var r = radio(f), a = f.g - .12; return [f.x + Math.cos(a) * r, f.y + Math.sin(a) * r]; }
	function anillo() {
		aro.hidden = !sel || !!inicio;
		if (aro.hidden) { return; }
		var r = Math.round(radio(sel) * S);
		if (aro._r !== r) { aro._r = r; aro.style.width = aro.style.height = 2 * r + 'px'; }
		aro.style.transform = 'translate(' + (sel.x * S + ox - r) + 'px,' + (sel.y * S + oy - r) + 'px) rotate(' + (sel.g - .12) + 'rad)';
	}

	/* ---------- Taille ---------- */
	function medir() {
		var r = lienzo.getBoundingClientRect(), baja = creando && abajo.matches ? panel.offsetHeight : 0;
		if (!r.width || !r.height) { return; }
		var clave = [r.width, r.height, baja, window.devicePixelRatio].join();
		if (clave === medida) { return; }
		medida = clave; soltar();
		w = r.width; h = r.height; libre = h - baja;
		// Très grands écrans : l'œuvre est plafonnée à 3 millions de pixels ; le visage, dessiné une seule fois, reste au plus net.
		var nitido = Math.min(2, window.devicePixelRatio || 1);
		dpr = Math.min(nitido, Math.max(1, Math.sqrt(3e6 / (w * h))));
		[ctx, alto].forEach(function (x) { x.canvas.width = Math.round(w * dpr); x.canvas.height = Math.round(h * dpr); });
		cara.canvas.width = Math.round(w * nitido); cara.canvas.height = Math.round(h * nitido);
		var movil = w < 760;
		S = movil ? Math.max(w / 480, Math.min(w / 430, libre / 760)) : Math.max(w / 1280, h / 660);
		ox = w / 2 - CX * S; oy = libre * (movil ? .5 : .53) - CY * S;
		// Accueil au téléphone : la toile passe sous le titre, le visage se centre dans la place qui reste.
		if (movil && !creando) { var tx = seccion.querySelector('.m-taller-texto'); oy = (tx.offsetTop + tx.offsetHeight + h - 50) / 2 - CY * S; }
		poner(cara, nitido); pintarRostro(cara, 1);
		if (!inicio) { rehacer(); }
		pedir();
	}

	/* ---------- Actions ---------- */
	function copia() { return obra.map(function (el) { return Object.assign({}, el); }); }
	function recordar() { pasado.push(copia()); if (pasado.length > 60) { pasado.shift(); } botones(); }
	function terminar() { inicio = 0; cara.canvas.style.opacity = 1; }
	function decir(txt) { aviso.textContent = txt; clearTimeout(aviso._t); aviso._t = setTimeout(function () { aviso.textContent = ''; }, 5000); }
	function nueva(x, y) {
		var f = forma(color, .9, MOLDES[molde++ % MOLDES.length].map(function (p) { return [p[0] * 100, p[1] * 100]; }));
		f.x = x; f.y = y; f.g = Math.random() * 6.28; f.e = .7 + Math.random() * .5;
		return f;
	}
	function sorpresa() {
		recordar(); terminar(); sel = null;
		var cols = ['malva', 'salvia', 'agua', 'pizarra', 'oro', 'terracota'].sort(function () { return Math.random() - .5; });
		var mw = Math.max(260, w / S / 2), mh = Math.max(220, h / S / 2);
		obra = [];
		for (var i = 0; i < 9; i++) {
			var f = nueva(CX + (Math.random() * 2 - 1) * mw, CY + (Math.random() * 2 - 1) * mh);
			f.c = cols[i % cols.length]; f.a = i % 4 === 3 ? .5 : .9; f.e = 1.1 + Math.random() * 1.3; obra.push(f);
		}
		var y = CY + (Math.random() - .5) * mh, pts = [];
		for (var k = 0; k <= 7; k++) { pts.push([CX - mw * 1.1 + k * mw * 2.2 / 7, y + (Math.random() - .5) * mh * 1.1]); }
		obra.push({ k: 'trazo', s: 'hilo', c: 'tinta', camino: curva(pts, false) });
		if (document.documentElement.classList.contains('anim')) { inicio = performance.now(); } else { rehacer(); }
		pedir(); botones();
	}
	function deshacer() { if (!pasado.length) { return; } terminar(); obra = pasado.pop(); sel = null; rehacer(); pedir(); botones(); }
	function vaciar() { if (!obra.length) { return; } recordar(); terminar(); obra = []; sel = null; rehacer(); pedir(); }
	function borrar() { if (!sel) { return; } recordar(); obra.splice(obra.indexOf(sel), 1); sel = null; rehacer(); pedir(); }
	function guardar() {
		// Image nette (2×), cadrée comme à l'écran, sur le papier, signée en bas.
		var k = Math.max(2, 1600 / w), c = document.createElement('canvas'), art = document.createElement('canvas');
		c.width = art.width = Math.round(w * k); c.height = art.height = Math.round(libre * k);
		var x = c.getContext('2d'), a = art.getContext('2d');
		poner(a, k); obra.forEach(function (el) { pintarElemento(a, el); });
		x.fillStyle = '#f2ece4'; x.fillRect(0, 0, c.width, c.height); x.drawImage(art, 0, 0);
		if (conRostro) { poner(x, k); pintarRostro(x, 1); }
		x.setTransform(k, 0, 0, k, 0, 0); x.fillStyle = '#232326'; x.font = '300 15px Jost, sans-serif'; x.textAlign = 'right';
		x.fillText('O N I R I A', w - 24, libre - 22);
		c.toBlob(function (b) {
			// Au téléphone : la feuille de partage du système, d'où l'on enregistre l'image dans ses photos.
			var archivo = !fino && window.File ? new File([b], 'oniria-obra.png', { type: 'image/png' }) : null;
			if (archivo && navigator.canShare && navigator.canShare({ files: [archivo] })) {
				navigator.share({ files: [archivo] }).catch(function (er) { if (er.name !== 'AbortError') { descargar(b); } });
			} else { descargar(b); }
		}, 'image/png');
	}
	function descargar(b) {
		var u = URL.createObjectURL(b), e = document.createElement('a');
		e.href = u; e.download = 'oniria-obra.png'; document.body.appendChild(e); e.click(); e.remove();
		setTimeout(function () { URL.revokeObjectURL(u); }, 4000);
		decir(aviso.dataset.guardada);
	}
	function botones() { var d = panel.querySelector('[data-accion="deshacer"]'); d.setAttribute('aria-disabled', String(!pasado.length)); }
	function marcar(grupo, valor) {
		panel.querySelectorAll('[data-' + grupo + ']').forEach(function (b) { b.setAttribute('aria-pressed', String(b.dataset[grupo] === valor)); });
		
	}

	/* ---------- Souris, doigt, clavier ---------- */
	function punto(e) { var r = gesto && marco || (marco = lienzo.getBoundingClientRect()); return [(e.clientX - r.left - ox) / S, (e.clientY - r.top - oy) / S]; }
	function formaEn(p) {
		for (var i = obra.length - 1; i >= 0; i--) {
			var f = obra[i]; if (f.k !== 'forma') { continue; }
			var dx = p[0] - f.x, dy = p[1] - f.y, c = Math.cos(-f.g), s = Math.sin(-f.g);
			ctx.setTransform(1, 0, 0, 1, 0, 0);
			if (ctx.isPointInPath(f.camino, (dx * c - dy * s) / f.e, (dx * s + dy * c) / f.e)) { return f; }
		}
		return null;
	}
	function mover(f, p, tipo) {
		recordar(); muestra = false;
		sel = obra[obra.indexOf(f)];
		gesto = { tipo: tipo, p: p, x: sel.x, y: sel.y, e: sel.e, g: sel.g, d: Math.hypot(p[0] - sel.x, p[1] - sel.y), a: Math.atan2(p[1] - sel.y, p[0] - sel.x) };
		separar();
	}
	// Deux doigts sur une forme : on la déplace, l'agrandit et la tourne d'un même geste.
	function pinza() {
		var k = Object.keys(dedos), a = dedos[k[0]], b = dedos[k[1]];
		return { d: Math.max(10, Math.hypot(b[0] - a[0], b[1] - a[1])), a: Math.atan2(b[1] - a[1], b[0] - a[0]), m: [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2] };
	}
	lienzo.addEventListener('pointerdown', function (e) {
		if (gesto) {
			if (gesto.tipo !== 'trazo' && gesto.tipo !== 'pinza' && e.pointerType === 'touch') {
				e.preventDefault(); lienzo.setPointerCapture(e.pointerId); dedos[e.pointerId] = punto(e);
				gesto.tipo = 'pinza'; gesto.ini = pinza(); gesto.x = sel.x; gesto.y = sel.y; gesto.e = sel.e; gesto.g = sel.g;
			}
			return;
		}
		if (e.button || (!creando && e.pointerType !== 'mouse')) { return; }
		e.preventDefault(); lienzo.focus({ preventScroll: true }); if (inicio) { terminar(); rehacer(); }
		lienzo.setPointerCapture(e.pointerId);
		marco = null; var p = punto(e); dedos = {}; dedos[e.pointerId] = p;
		if (sel && util !== 'goma') {
			var q = asa(sel);
			if (Math.hypot(p[0] - q[0], p[1] - q[1]) < (e.pointerType === 'mouse' ? 24 : 40)) { mover(sel, p, 'girar'); return; }
			if (Math.hypot(p[0] - sel.x, p[1] - sel.y) < radio(sel)) { mover(sel, p, 'mover'); return; }
		}
		if (util === 'forma') {
			var f = formaEn(p);
			if (!f) { recordar(); f = nueva(p[0], p[1]); obra.push(f); sel = f; muestra = false; gesto = { tipo: 'mover', p: p, x: f.x, y: f.y, gomas: [] }; } else { mover(f, p, 'mover'); }
		} else {
			recordar(); sel = null;
			actual = { k: 'trazo', s: util === 'goma' ? 'goma' : estilo, c: color, pts: [p, [p[0] + .1, p[1] + .1]], hecho: 0, z: 1 + Math.floor(Math.random() * 1e6) };
			gesto = { tipo: 'trazo' };
		}
		pedir();
	});
	lienzo.addEventListener('pointermove', function (e) {
		if (gesto && !dedos[e.pointerId]) { return; } // un deuxième doigt posé pendant un trait ne compte pas
		var p = punto(e);
		if (!gesto) {
			marco = null;
			if (e.pointerType === 'mouse') {
				var enAnillo = sel && util !== 'goma' && Math.hypot(p[0] - sel.x, p[1] - sel.y) < radio(sel) + 14;
				lienzo.style.cursor = enAnillo || (util === 'forma' && formaEn(p)) ? 'grab' : 'crosshair';
			}
			return;
		}
		if (gesto.tipo === 'trazo') {
			var evs = e.getCoalescedEvents ? e.getCoalescedEvents() : [];
			(evs.length ? evs : [e]).forEach(function (ev) {
				var q = punto(ev), u = actual.pts[actual.pts.length - 1];
				if (Math.hypot(q[0] - u[0], q[1] - u[1]) > (actual.s === 'papel' ? 9 : actual.s === 'puntos' ? 4 : 2.5)) { actual.pts.push(q); }
			});
		} else if (gesto.tipo === 'pinza') {
			dedos[e.pointerId] = p; var z = pinza(), n = gesto.ini;
			sel.e = Math.max(.15, Math.min(5, gesto.e * z.d / n.d)); sel.g = gesto.g + z.a - n.a;
			sel.x = gesto.x + z.m[0] - n.m[0]; sel.y = gesto.y + z.m[1] - n.m[1];
		} else if (gesto.tipo === 'mover') {
			sel.x = gesto.x + p[0] - gesto.p[0]; sel.y = gesto.y + p[1] - gesto.p[1];
		} else {
			sel.e = Math.max(.15, Math.min(5, gesto.e * Math.hypot(p[0] - sel.x, p[1] - sel.y) / Math.max(10, gesto.d)));
			sel.g = gesto.g + Math.atan2(p[1] - sel.y, p[0] - sel.x) - gesto.a;
		}
		pedir();
	});
	function soltar(e) {
		if (!gesto || (e && !dedos[e.pointerId])) { return; }
		if (actual) {
			var papel = actual.s === 'papel';
			if (papel) {
				guardarVivo();
				if (actual.pts.length > 2) { actual.camino = curva(alisar(actual.pts, true), true); }
				poner(ctx, dpr); pintarElemento(ctx, actual);
			} else {
				pintarActual(true); fijarVivo();
				if (actual.s !== 'puntos') { actual.camino = trazo(actual.pts, 0, true); }
			}
			obra.push(actual); actual = null;
		} else {
			// Repose la forme à sa place exacte, puis ce qui est devant.
			if (gesto.gomas.length) { rehacer(); } else {
				poner(ctx, dpr); pintarElemento(ctx, sel);
				if (gesto.alto) { ctx.setTransform(1, 0, 0, 1, 0, 0); ctx.drawImage(alto.canvas, 0, 0); }
				guardarVivo(); guardarAlto();
			}
		}
		gesto = null; dedos = {}; pedir();
	}
	// Au doigt, hors de l'atelier : la page défile normalement ; toucher l'œuvre ouvre l'atelier.
	lienzo.addEventListener('click', function () { if (!creando && !fino) { taller(true); } });
	lienzo.addEventListener('pointerup', soltar);
	lienzo.addEventListener('pointercancel', soltar);
	lienzo.addEventListener('keydown', function (e) {
		if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z') { e.preventDefault(); deshacer(); return; }
		var fs = obra.filter(function (f) { return f.k === 'forma'; }), pas = { ArrowLeft: [-14, 0], ArrowRight: [14, 0], ArrowUp: [0, -14], ArrowDown: [0, 14] }[e.key];
		if (e.key === 'Enter' && fs.length) { sel = fs[(fs.indexOf(sel) + 1) % fs.length]; }
		else if (sel && !gesto && pas) { sel.x += pas[0]; sel.y += pas[1]; }
		else if (sel && (e.key === '+' || e.key === '-')) { sel.e *= e.key === '+' ? 1.08 : .92; }
		else if (sel && (e.key === 'Delete' || e.key === 'Backspace')) { borrar(); }
		else { return; }
		e.preventDefault(); terminar(); rehacer(); pedir();
	});

	panel.addEventListener('click', function (e) {
		var b = e.target.closest('button'); if (!b) { return; }
		var d = b.dataset;
		if (d.util) { util = d.util; marcar('util', util); marcar('estilo', util === 'pincel' ? estilo : ''); if (util !== 'forma') { sel = null; pedir(); } }
		if (d.color) { color = d.color; marcar('color', color); if (sel && !muestra) { recordar(); sel.c = color; rehacer(); pedir(); } }
		if (d.estilo) { estilo = d.estilo; marcar('estilo', estilo); util = 'pincel'; marcar('util', util); sel = null; pedir(); }
		if (d.accion === 'sorpresa') { sorpresa(); }
		if (d.accion === 'rostro') { conRostro = !conRostro; b.setAttribute('aria-pressed', String(conRostro)); cara.canvas.style.visibility = conRostro ? '' : 'hidden'; }
		if (d.accion === 'deshacer') { deshacer(); }
		if (d.accion === 'vaciar') { vaciar(); }
		if (d.accion === 'guardar') { guardar(); }
	});

	/* ---------- Mode atelier (plein écran) ---------- */
	var abrir = seccion.querySelector('.m-crear'), salir = seccion.querySelector('.m-salir');
	var ajenos = [].slice.call(document.body.children).concat([].slice.call(document.querySelectorAll('main > *'))).filter(function (n) { return n !== seccion && !n.contains(seccion) && n.tagName !== 'SCRIPT'; });
	function taller(si) {
		creando = si;
		document.documentElement.classList.toggle('m-creando', si);
		ajenos.forEach(function (n) { n.inert = si; });
		medir();
		(si ? panel.querySelector('button') : abrir).focus({ preventScroll: true });
	}
	abrir.addEventListener('click', function () { taller(true); });
	salir.addEventListener('click', function () { taller(false); });
	document.addEventListener('keydown', function (e) { if (creando && e.key === 'Escape') { taller(false); } });

	obra = escenaInicial();
	if (fino) { sel = obra[7]; muestra = true; } // l'anneau invite à jouer ; il ne change de couleur qu'une fois touché
	marcar('util', util); marcar('color', color); marcar('estilo', estilo); botones();
	if (document.documentElement.classList.contains('anim')) { inicio = performance.now(); }
	new ResizeObserver(medir).observe(lienzo);
	medir();
	seccion.classList.add('m-listo');
})();
